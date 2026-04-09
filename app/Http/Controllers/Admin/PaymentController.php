<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Payment\CheckoutRequest;
use Stripe\Webhook;
use Illuminate\Support\Facades\Http;
use App\Models\Payment;
use Illuminate\Support\Facades\Log;
use Stripe\Exception\SignatureVerificationException;


class PaymentController extends Controller
{
    public function __construct(
        private PaymentService $paymentService
    ) {}

    /**
     * Show property listing / checkout page
     */
    public function index()
    {
        // Demo properties — in real app these come from DB
        $properties = [
            [
                'id'          => 1,
                'title'       => 'Luxury Apartment - Downtown',
                'description' => 'Modern 2-bedroom apartment with city view.',
                'price'       => 1500.00,
                'image'       => 'https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?w=400',
            ],
            [
                'id'          => 2,
                'title'       => 'Beach House - Malibu',
                'description' => 'Stunning 4-bedroom beach house with ocean view.',
                'price'       => 3200.00,
                'image'       => 'https://images.unsplash.com/photo-1499793983690-e29da59ef1c2?w=400',
            ],
            [
                'id'          => 3,
                'title'       => 'Studio Flat - City Center',
                'description' => 'Cozy studio flat, perfect for professionals.',
                'price'       => 750.00,
                'image'       => 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=400',
            ],
        ];

        return view('admin.payments.index', compact('properties'));
    }

    /**
     * Create Stripe Checkout session and redirect
     */
    // clean, reusable, testable
    public function checkout(CheckoutRequest $request)
    {
        $session = $this->paymentService->createCheckoutSession(
            $request->validated(),
            Auth::user()   // ← pass full user object for Stripe Customer
        );

        return redirect($session->url);
    }

    /**
     * Handle successful payment return from Stripe
     */
    // — pass Auth::id()
     public function success(Request $request)
    {
        $request->validate(['session_id' => 'required|string']);

        $payment = $this->paymentService->handleSuccess($request->session_id);

        return view('admin.payments.success', compact('payment'));
    }

    /**
     * Handle cancelled payment
     */
    public function cancel()
    {
        return view('admin.payments.cancel');
    }


    // payument with paypal

    public function showPaymentPage()
    {
        return view('payment', [
            'paypalClientId' => config('services.paypal.client_id'),
            'paypalCurrency' => config('services.paypal.currency'),
            'invoice_id'     => 'INV-001', // your dynamic invoice ID
        ]);
    }

    // / In your IPN handler route/
    public function handleIPN(Request $request)
    {
        $myPost = $request->all();

        // Send back to PayPal to verify
        $response = Http::asForm()->post(
            'https://ipnpb.sandbox.paypal.com/cgi-bin/webscr',
            $myPost + ['cmd' => '_notify-validate']
        );

        if ($response->body() === 'VERIFIED') {
            // ✅ Payment is real — update your DB, send email, etc.
        } else {
            // ❌ Invalid — log and ignore
        }
    }




    public function webhook(\Illuminate\Http\Request $request)
    {
        $payload   = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $secret    = config('services.stripe.webhook_secret');

        try {
            $event = Webhook::constructEvent($payload, $sigHeader, $secret);
        } catch (SignatureVerificationException $e) {
            Log::warning('Stripe webhook signature failed');
            return response()->json(['error' => 'Invalid signature'], 400);
        }

        match ($event->type) {
            'checkout.session.completed' =>
            $this->paymentService->handleWebhookSuccess($event->data->object),
            'checkout.session.expired' =>
            $this->paymentService->handleWebhookExpired($event->data->object),
            default => null
        };

        return response()->json(['status' => 'ok']);
    }
}
