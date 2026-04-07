<?php

namespace App\Services;

use App\Models\Payment;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PayPalService
{
    private string $apiBase;
    private string $ipnUrl;

    public function __construct()
    {
        $this->apiBase = config('services.paypal.api_base');
        $this->ipnUrl  = config('services.paypal.ipn_url');
    }

    // =============================================
    // GET ACCESS TOKEN (OAuth2)
    // =============================================
    private function getAccessToken(): string
    {
        $response = Http::withBasicAuth(
            config('services.paypal.client_id'),
            config('services.paypal.secret')
        )->asForm()->post("{$this->apiBase}/v1/oauth2/token", [
            'grant_type' => 'client_credentials',
        ]);

        if (!$response->successful()) {
            Log::error('PayPal token fetch failed', $response->json());
            throw new \Exception('Unable to authenticate with PayPal.');
        }

        return $response->json('access_token');
    }

    // =============================================
    // CREATE PENDING PAYMENT IN DB
    // =============================================
    public function createPendingPayment(array $property, ?int $userId = null): Payment
    {
        return Payment::create([
            'gateway'              => Payment::GATEWAY_PAYPAL,
            'property_title'       => $property['title'],
            'property_description' => $property['description'] ?? null,
            'amount'               => $property['price'],
            'currency'             => strtoupper(config('services.paypal.currency', 'USD')),
            'status'               => Payment::STATUS_PENDING,
            'user_id'              => $userId,
        ]);
    }

    // =============================================
    // ATTACH ORDER ID — called from JS after createOrder
    // Returns payment so controller can confirm it
    // =============================================
    public function attachOrderId(int $paymentId, string $paypalOrderId, int $userId): Payment
    {
        $payment = Payment::where('id', $paymentId)
            ->where('user_id', $userId)
            ->where('gateway', Payment::GATEWAY_PAYPAL)
            ->firstOrFail();

        $payment->update(['paypal_order_id' => $paypalOrderId]);

        return $payment->fresh();
    }

    // =============================================
    // CAPTURE ORDER via PayPal REST API
    // =============================================
  private function captureOrder(string $paypalOrderId): array
{
    $token = $this->getAccessToken();

    $response = Http::withToken($token)
        ->withHeaders([
            'Content-Type'                  => 'application/json',
            'PayPal-Request-Id'             => uniqid('capture_', true), // idempotency key
        ])
        ->send('POST', "{$this->apiBase}/v2/checkout/orders/{$paypalOrderId}/capture");
        // ↑ No ->withBody() or ->post() with data — PayPal capture needs empty body

    Log::info('PayPal capture raw response', [
        'order_id'    => $paypalOrderId,
        'http_status' => $response->status(),
        'body'        => $response->body(),
    ]);

    if (!$response->successful()) {
        $errorBody = $response->json();
        $errorMsg  = $errorBody['message']
            ?? $errorBody['error_description']
            ?? $response->body();

        throw new \Exception('PayPal API error: ' . $errorMsg);
    }

    return $response->json();
}

    // =============================================
    // HANDLE CAPTURE — save order_id AND capture in one shot
    // This fixes the race condition — no separate saveOrder needed
    // =============================================
    public function handleCaptureSuccess(string $paypalOrderId, int $paymentId, int $userId): Payment
    {
        // Step 1 — find payment by DB id (not order_id — more reliable)
        $payment = Payment::where('id', $paymentId)
            ->where('user_id', $userId)
            ->where('gateway', Payment::GATEWAY_PAYPAL)
            ->firstOrFail();

        // Step 2 — save order_id now (in case saveOrder AJAX was slow)
        if (empty($payment->paypal_order_id)) {
            $payment->update(['paypal_order_id' => $paypalOrderId]);
        }

        // Step 3 — call PayPal API to capture
        $orderData = $this->captureOrder($paypalOrderId);

        // Step 4 — extract transaction ID from response
        $transactionId = $orderData['purchase_units'][0]['payments']['captures'][0]['id']
            ?? null;

        $paypalStatus = $orderData['status'] ?? null;

        Log::info('PayPal capture result', [
            'paypal_status'  => $paypalStatus,
            'transaction_id' => $transactionId,
            'payment_id'     => $payment->id,
        ]);

        // Step 5 — update DB to paid
        if ($paypalStatus === 'COMPLETED') {
            $payment->update([
                'status'               => Payment::STATUS_PAID,
                'paypal_transaction_id' => $transactionId,
                'paypal_paid_at'       => now(),
            ]);
        } else {
            // PayPal returned non-COMPLETED status
            $payment->update(['status' => Payment::STATUS_FAILED]);
            throw new \Exception('PayPal order status: ' . $paypalStatus);
        }

        return $payment->fresh();
    }

    // =============================================
    // IPN VERIFICATION
    // =============================================
    public function verifyIpn(array $ipnData): bool
    {
        $response = Http::withOptions(['verify' => false]) // sandbox SSL
            ->asForm()
            ->post($this->ipnUrl, array_merge(
                $ipnData,
                ['cmd' => '_notify-validate']
            ));

        Log::info('PayPal IPN verify response', ['body' => $response->body()]);

        return trim($response->body()) === 'VERIFIED';
    }

    // =============================================
    // HANDLE IPN
    // =============================================
    public function handleIpn(array $ipnData): void
    {
        $paymentStatus = $ipnData['payment_status'] ?? null;
        $txnId         = $ipnData['txn_id']          ?? null;
        $invoiceId     = $ipnData['invoice']          ?? null;

        Log::info('PayPal IPN processing', [
            'payment_status' => $paymentStatus,
            'txn_id'         => $txnId,
            'invoice'        => $invoiceId,
        ]);

        // Find by invoice (our payment DB id) or transaction id
        $payment = Payment::where('id', $invoiceId)
            ->orWhere('paypal_transaction_id', $txnId)
            ->orWhere('paypal_order_id', $txnId)
            ->first();

        if (!$payment) {
            Log::warning('PayPal IPN: no matching payment found', [
                'invoice' => $invoiceId,
                'txn_id'  => $txnId,
            ]);
            return;
        }

        match (strtolower((string) $paymentStatus)) {
            'completed' => $this->markIpnPaid($payment, $txnId),
            'failed',
            'denied',
            'expired'   => $this->markIpnFailed($payment),
            'refunded'  => $this->markIpnRefunded($payment),
            default     => Log::info('IPN unhandled status', ['status' => $paymentStatus]),
        };
    }

    private function markIpnPaid(Payment $payment, ?string $txnId): void
    {
        if ($payment->status !== Payment::STATUS_PAID) {
            $payment->update([
                'status'                => Payment::STATUS_PAID,
                'paypal_transaction_id' => $txnId,
                'paypal_paid_at'        => now(),
            ]);
            Log::info('IPN marked paid', ['payment_id' => $payment->id]);
        }
    }

    private function markIpnFailed(Payment $payment): void
    {
        $payment->update(['status' => Payment::STATUS_FAILED]);
        Log::info('IPN marked failed', ['payment_id' => $payment->id]);
    }

    private function markIpnRefunded(Payment $payment): void
    {
        $payment->update(['status' => 'refunded']);
        Log::info('IPN marked refunded', ['payment_id' => $payment->id]);
    }
}
