@extends('admin.layout')

@section('title', 'Payment Successful')

@section('content')

<div class="max-w-md mx-auto bg-white rounded-lg shadow p-8 text-center mt-10">

    <div class="text-green-500 text-6xl mb-4">✓</div>

    <h2 class="text-2xl font-bold text-gray-800 mb-2">Payment Successful!</h2>
    <p class="text-gray-500 mb-6">Thank you for your payment. Here are your details:</p>

    <div class="bg-gray-50 rounded p-4 text-left space-y-2 mb-6">
        <div class="flex justify-between">
            <span class="text-gray-500">Property</span>
            <span class="font-semibold">{{ $payment->property_title }}</span>
        </div>
        <div class="flex justify-between">
            <span class="text-gray-500">Amount Paid</span>
            <span class="font-semibold text-green-600">
                ${{ number_format($payment->amount, 2) }}
            </span>
        </div>
        <div class="flex justify-between">
            <span class="text-gray-500">Status</span>
            <span class="bg-green-100 text-green-700 px-2 py-0.5 rounded text-sm">
                {{ ucfirst($payment->status) }}
            </span>
        </div>
        <div class="flex justify-between">
            <span class="text-gray-500">Transaction ID</span>
            <span class="text-xs text-gray-400 truncate max-w-xs">
                {{ $payment->stripe_session_id }}
            </span>
        </div>
    </div>

    <a href="{{ route('payment.index') }}"
        class="bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700">
        Back to Properties
    </a>
</div>

@endsection
