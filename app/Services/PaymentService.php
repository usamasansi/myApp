<?php

namespace App\Services;

use App\Models\Payment;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use Illuminate\Support\Facades\Log;


class PaymentService
{
    public function __construct()
    {
        // constructor stays clean
    }

    private function boot(): void
    {
        Stripe::setApiKey(config('services.stripe.secret'));
    }






    /**
     * Create a Stripe Checkout session and store pending payment
     */
    public function createCheckoutSession(array $property, ?int $userId = null): Session
    {
        $this->boot();
        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency'     => 'usd',
                    'product_data' => [
                        'name'        => $property['title'],
                        'description' => $property['description'],
                    ],
                    'unit_amount' => (int) ($property['price'] * 100), // cents
                ],
                'quantity' => 1,
            ]],
            'metadata' => [
                'user_id' => $userId,
            ],
            'mode'        => 'payment',
            'success_url' => route('payment.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url'  => route('payment.cancel'),
        ]);

        // Store pending payment in DB
        Payment::create([
            'stripe_session_id'   => $session->id,
            'property_title'      => $property['title'],
            'property_description' => $property['description'],
            'amount'              => $property['price'],
            'currency'            => 'usd',
            'status'              => 'pending',
            'user_id'             => $userId,
        ]);

        return $session;
    }

    /**
     * Verify session and mark payment as paid
     */
    // ✅ handleSuccess() — verify session belongs to this user
    public function handleSuccess(string $sessionId, int $userId): Payment
    {
        $this->boot();
        $session = Session::retrieve($sessionId);

        // Find record AND verify it belongs to this user
        $payment = Payment::where('stripe_session_id', $sessionId)
            ->where('user_id', $userId)   // ← ownership check
            ->firstOrFail();              // 404 if not found or wrong user

        if ($session->payment_status === 'paid' && $payment->status !== 'paid') {
            $payment->update(['status' => 'paid']);
        }

        return $payment;
    }


    /**
     * Handle Stripe Webhook: Payment Success
     */
    public function handleWebhookSuccess($session): void
    {
        $payment = Payment::where('stripe_session_id', $session->id)->first();

        if (!$payment) {
            Log::warning('Webhook Success: Payment not found', [
                'session_id' => $session->id
            ]);
            return;
        }

        // Avoid duplicate updates (important for webhooks)
        if ($payment->status === 'paid') {
            return;
        }

        $payment->update([
            'status' => 'paid',
        ]);

        Log::info('Payment marked as PAID via webhook', [
            'session_id' => $session->id
        ]);
    }

    /**
     * Handle Stripe Webhook: Session Expired
     */
    public function handleWebhookExpired($session): void
    {
        $payment = Payment::where('stripe_session_id', $session->id)->first();

        if (!$payment) {
            Log::warning('Webhook Expired: Payment not found', [
                'session_id' => $session->id
            ]);
            return;
        }

        // Only update if still pending
        if ($payment->status === 'pending') {
            $payment->update([
                'status' => 'expired',
            ]);

            Log::info('Payment marked as EXPIRED via webhook', [
                'session_id' => $session->id
            ]);
        }
    }
}
