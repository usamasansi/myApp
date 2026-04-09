@extends('admin.layout')
@section('title', 'Payment Successful')
@section('content')

<div class="max-w-lg mx-auto mt-10">
    <div class="bg-white rounded-lg shadow p-8 text-center">

        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
        </div>

        <h2 class="text-2xl font-bold text-gray-800 mb-1">Payment Confirmed</h2>
        <p class="text-gray-500 mb-6">Your booking has been secured.</p>

        <div class="bg-gray-50 rounded-lg p-5 text-left space-y-3 mb-6">
            <div class="flex justify-between py-2 border-b border-gray-100">
                <span class="text-gray-500 text-sm">Property</span>
                <span class="font-medium text-sm">{{ $payment->property_title }}</span>
            </div>
            <div class="flex justify-between py-2 border-b border-gray-100">
                <span class="text-gray-500 text-sm">Amount paid</span>
                <span class="font-semibold text-green-600">${{ number_format($payment->amount, 2) }}</span>
            </div>
            <div class="flex justify-between py-2 border-b border-gray-100">
                <span class="text-gray-500 text-sm">Status</span>
                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">
                    {{ ucfirst($payment->status) }}
                </span>
            </div>
            <div class="flex justify-between py-2 border-b border-gray-100">
                <span class="text-gray-500 text-sm">Payment ID</span>
                <span class="text-xs text-gray-400 font-mono">{{ $payment->stripe_payment_intent_id ?? $payment->stripe_session_id }}</span>
            </div>
            <div class="flex justify-between py-2">
                <span class="text-gray-500 text-sm">Date</span>
                <span class="text-sm">{{ $payment->stripe_paid_at?->format('M d, Y H:i') ?? now()->format('M d, Y H:i') }}</span>
            </div>
        </div>

        <a href="{{ route('payment.index') }}"
            class="inline-block bg-indigo-600 text-white px-8 py-3 rounded-lg hover:bg-indigo-700 transition font-medium">
            Back to Properties
        </a>
    </div>
</div>

@endsection
