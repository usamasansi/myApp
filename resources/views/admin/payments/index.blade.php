@extends('admin.layout')

@section('title', 'Properties')

@section('content')

    <h2 class="text-xl font-bold mb-6">Available Properties</h2>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach ($properties as $property)
            <div class="bg-white rounded-lg shadow overflow-hidden">

                <img src="{{ $property['image'] }}" alt="{{ $property['title'] }}" class="w-full h-48 object-cover">

                <div class="p-4">
                    <h3 class="font-bold text-lg mb-1">{{ $property['title'] }}</h3>
                    <p class="text-gray-500 text-sm mb-3">{{ $property['description'] }}</p>
                    <p class="text-green-600 font-bold text-xl mb-4">
                        ${{ number_format($property['price'], 2) }}
                    </p>


                    {{-- Inside each property card, below the Stripe button --}}

                    <form action="{{ route('payment.checkout') }}" method="POST" class="mb-2">
                        @csrf
                        <input type="hidden" name="title" value="{{ $property['title'] }}">
                        <input type="hidden" name="description" value="{{ $property['description'] }}">
                        <input type="hidden" name="price" value="{{ $property['price'] }}">
                        <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700">
                            Pay with Stripe
                        </button>
                    </form>

                    <form action="{{ route('paypal.show') }}" method="POST">
                        @csrf
                        <input type="hidden" name="title" value="{{ $property['title'] }}">
                        <input type="hidden" name="description" value="{{ $property['description'] }}">
                        <input type="hidden" name="price" value="{{ $property['price'] }}">
                        <button type="submit"
                            class="w-full bg-yellow-400 text-gray-900 py-2 rounded hover:bg-yellow-500 font-semibold">
                            Pay with PayPal
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

@endsection
