<?php

namespace App\Services;

use App\Models\Refund;
use App\Models\StripeCustomer;
use App\Models\WebhookLog;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Stripe\Stripe;
use Stripe\Customer;
use Stripe\Checkout\Session;
use Stripe\Refund as StripeRefund;


class PaymentService
{
    public function __construct()
    {
        Stripe::setApiKey(config('services.stripe.secret'));
    }

    // =============================================
    // GET OR CREATE STRIPE CUSTOMER
    // Top companies always attach a customer object
    // so cards can be saved, receipts emailed etc.
    // =============================================

    public function getOrCreateStripeCustomer(\App\Models\User $user): string
    {
        $existing = StripeCustomer::where('user_id', $user->id)->first();

        if ($existing) {
            return $existing->stripe_customer_id;
        }

        $customer = Customer::create([
            'email'    => $user->email,
            'name'     => $user->name,
            'metadata' => ['user_id' => $user->id],
        ]);

        StripeCustomer::create([
            'user_id'            => $user->id,
            'stripe_customer_id' => $customer->id,
        ]);

        return $customer->id;
    }


    private function boot(): void
    {
        Stripe::setApiKey(config('services.stripe.secret'));
    }






    // =============================================
    // CREATE CHECKOUT SESSION — pro version
    // =============================================
    public function createCheckoutSession(array $property, \App\Models\User $user): Session
    {
        $amountCents     = (int) round($property['price'] * 100); // always integer cents
        $idempotencyKey  = 'checkout_' . $user->id . '_' . uniqid();
        $stripeCustomerId = $this->getOrCreateStripeCustomer($user);

        // Create pending DB record FIRST — before calling Stripe
        $payment = Payment::create([
            'gateway'          => Payment::GATEWAY_STRIPE,
            'property_title'   => $property['title'],
            'property_description' => $property['description'] ?? null,
            'amount'           => $property['price'],
            'amount_cents'     => $amountCents,
            'currency'         => 'usd',
            'status'           => Payment::STATUS_PENDING,
            'user_id'          => $user->id,
            'stripe_customer_id' => $stripeCustomerId,
            'idempotency_key'  => $idempotencyKey,
        ]);

        $session = Session::create([
            'customer'             => $stripeCustomerId,
            'payment_method_types' => ['card'],
            'line_items'           => [[
                'price_data' => [
                    'currency'     => 'usd',
                    'product_data' => [
                        'name'        => $property['title'],
                        'description' => $property['description'] ?? '',
                    ],
                    'unit_amount' => $amountCents, // ← cents, not dollars
                ],
                'quantity' => 1,
            ]],
            'mode'        => 'payment',
            'success_url' => route('payment.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url'  => route('payment.cancel'),
            'metadata'    => [
                // ← Critical: attach your DB ids to the Stripe session
                // Webhook uses these to find the right record
                'payment_id' => $payment->id,
                'user_id'    => $user->id,
            ],
            'payment_intent_data' => [
                'metadata' => [
                    'payment_id' => $payment->id,
                    'user_id'    => $user->id,
                ],
            ],
        ], [
            'idempotency_key' => $idempotencyKey, // ← prevents duplicate sessions
        ]);

        // Save session ID back to the payment record
        $payment->update(['stripe_session_id' => $session->id]);

        return $session;
    }

   // =============================================
    // VERIFY SUCCESS — used by success page
    // =============================================
    public function handleSuccess(string $sessionId): Payment
    {
        $payment = Payment::where('stripe_session_id', $sessionId)
            ->firstOrFail();

        // If webhook already processed it — just return
        if ($payment->status === Payment::STATUS_PAID) {
            return $payment;
        }

        // Fallback: verify directly with Stripe API
        $session = Session::retrieve($sessionId);

        if ($session->payment_status === 'paid') {
            $payment->update([
                'status'                   => Payment::STATUS_PAID,
                'stripe_payment_intent_id' => $session->payment_intent,
                'stripe_paid_at'           => now(),
            ]);
        }

        return $payment->fresh();
    }


   // =============================================
    // HANDLE WEBHOOK — called by WebhookService
    // =============================================
    public function handleWebhookSuccess(object $session): void
    {
        // Find by metadata.payment_id — most reliable
        $paymentId = $session->metadata['payment_id'] ?? null;

        $payment = $paymentId
            ? Payment::find($paymentId)
            : Payment::where('stripe_session_id', $session->id)->first();

        if (!$payment) {
            Log::error('Webhook: payment not found', ['session_id' => $session->id]);
            return;
        }

        // Idempotent — safe to call multiple times
        if ($payment->status === Payment::STATUS_PAID) {
            return;
        }

        $payment->update([
            'status'                   => Payment::STATUS_PAID,
            'stripe_payment_intent_id' => $session->payment_intent,
            'stripe_paid_at'           => now(),
            'stripe_metadata'          => json_encode($session->metadata ?? []),
        ]);
    }


    public function handleWebhookExpired(object $session): void
    {
        $paymentId = $session->metadata['payment_id'] ?? null;
        $payment   = $paymentId
            ? Payment::find($paymentId)
            : Payment::where('stripe_session_id', $session->id)->first();

        $payment?->update(['status' => Payment::STATUS_FAILED]);
    }

    public function handleWebhookFailed(object $intent): void
    {
        $paymentId = $intent->metadata['payment_id'] ?? null;

        if ($paymentId) {
            Payment::where('id', $paymentId)->update([
                'status'         => Payment::STATUS_FAILED,
                'failure_reason' => $intent->last_payment_error?->message ?? 'Unknown',
            ]);
        }
    }

    public function handleWebhookRefund(object $charge): void
    {
        $payment = Payment::where('stripe_payment_intent_id', $charge->payment_intent)
            ->first();

        if (!$payment) return;

        foreach ($charge->refunds->data as $refund) {
            Refund::updateOrCreate(
                ['stripe_refund_id' => $refund->id],
                [
                    'payment_id' => $payment->id,
                    'amount'     => $refund->amount,
                    'reason'     => $refund->reason,
                    'status'     => $refund->status,
                ]
            );
        }

        $payment->update(['status' => 'refunded']);
    }

}
