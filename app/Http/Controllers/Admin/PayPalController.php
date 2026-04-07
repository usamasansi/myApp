<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\PayPalService;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class PayPalController extends Controller
{
    public function __construct(
        private PayPalService $payPalService
    ) {}

    public function show(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:1',
        ]);

        $payment = $this->payPalService->createPendingPayment(
            $request->only('title', 'description', 'price'),
            Auth::id()
        );

        return view('admin.payments.paypal', [
            'payment'        => $payment,
            'paypalClientId' => config('services.paypal.client_id'),
            'paypalCurrency' => config('services.paypal.currency'),
        ]);
    }

    // Save order ID only — still kept for safety but not relied on for capture
    public function saveOrder(Request $request)
    {
        $request->validate([
            'payment_id'      => 'required|integer|exists:payments,id',
            'paypal_order_id' => 'required|string',
        ]);

        $this->payPalService->attachOrderId(
            $request->payment_id,
            $request->paypal_order_id,
            Auth::id()
        );

        return response()->json(['status' => 'ok']);
    }

    // =============================================
    // CAPTURE — now receives BOTH order_id AND payment_id
    // =============================================
    public function capture(Request $request)
{
    $request->validate([
        'paypal_order_id' => 'required|string',
        'payment_id'      => 'required|integer|exists:payments,id',
    ]);

    try {
        $payment = $this->payPalService->handleCaptureSuccess(
            $request->paypal_order_id,
            $request->payment_id,
            Auth::id()
        );

        return response()->json([
            'status'     => 'success',
            'payment_id' => $payment->id,
        ]);

    } catch (\Exception $e) {
        // ← Always return JSON, never let Laravel return HTML error page
        Log::error('PayPal capture error', [
            'error'          => $e->getMessage(),
            'trace'          => $e->getTraceAsString(),
            'paypal_order_id'=> $request->paypal_order_id,
            'payment_id'     => $request->payment_id,
        ]);

        return response()->json([
            'status'  => 'error',
            'message' => $e->getMessage(), // now you see the REAL error
        ], 422);
    }
}

    public function success(Request $request)
    {
        $request->validate(['payment_id' => 'required|integer']);

        $payment = Payment::where('id', $request->payment_id)
            ->where('user_id', Auth::id())
            ->where('gateway', Payment::GATEWAY_PAYPAL)
            ->firstOrFail();

        return view('admin.payments.paypal-success', compact('payment'));
    }

    public function cancel()
    {
        return view('admin.payments.paypal-cancel');
    }
}
