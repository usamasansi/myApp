<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebhookLog;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Stripe\Webhook;
use Stripe\Exception\SignatureVerificationException;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    public function __construct(
        private PaymentService $paymentService
    ) {}

    public function handle(Request $request)
    {
        $payload   = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $secret    = config('services.stripe.webhook_secret');

        // ── Step 1: Verify Stripe signature ──────────
        try {
            $event = Webhook::constructEvent($payload, $sigHeader, $secret);
        } catch (SignatureVerificationException $e) {
            Log::warning('Stripe webhook: invalid signature');
            return response()->json(['error' => 'Invalid signature'], 400);
        } catch (\Exception $e) {
            Log::error('Stripe webhook: parse error', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Bad payload'], 400);
        }

        // ── Step 2: Idempotency — never process twice ─
        $alreadyProcessed = WebhookLog::where('stripe_event_id', $event->id)
            ->where('status', 'processed')
            ->exists();

        if ($alreadyProcessed) {
            return response()->json(['status' => 'already_processed'], 200);
        }

        // ── Step 3: Log the raw event ─────────────────
        $log = WebhookLog::updateOrCreate(
            ['stripe_event_id' => $event->id],
            [
                'event_type' => $event->type,
                'status'     => 'received',
                'payload'    => json_encode($event->data->object),
            ]
        );

        // ── Step 4: Handle each event type ───────────
        try {
            match ($event->type) {
                'checkout.session.completed'    => $this->paymentService->handleWebhookSuccess($event->data->object),
                'checkout.session.expired'      => $this->paymentService->handleWebhookExpired($event->data->object),
                'payment_intent.payment_failed' => $this->paymentService->handleWebhookFailed($event->data->object),
                'charge.refunded'               => $this->paymentService->handleWebhookRefund($event->data->object),
                'charge.dispute.created'        => Log::warning('Stripe dispute opened', ['event' => $event->id]),
                default                         => null,
            };

            $log->update(['status' => 'processed']);

        } catch (\Exception $e) {
            $log->update(['status' => 'failed', 'error' => $e->getMessage()]);
            Log::error('Stripe webhook handler failed', [
                'event_id' => $event->id,
                'type'     => $event->type,
                'error'    => $e->getMessage(),
            ]);
            // Still return 200 — returning 5xx causes Stripe to retry endlessly
        }

        return response()->json(['status' => 'ok'], 200);
    }
}
