@extends('admin.layout')
@section('title', 'Payment Cancelled')
@section('content')

<div class="max-w-md mx-auto bg-white rounded-lg shadow p-8 text-center mt-10">
    <div class="text-red-500 text-6xl mb-4">✕</div>
    <h2 class="text-2xl font-bold text-gray-800 mb-2">Payment Cancelled</h2>
    <p class="text-gray-500 mb-6">Your PayPal payment has been cancelled.</p>

    <div class="bg-gray-50 rounded p-4 text-left space-y-2 mb-6">



    </div>

    <a href="{{ route('payment.index') }}"
        class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
        Back to Properties
    </a>
</div>

@endsection
