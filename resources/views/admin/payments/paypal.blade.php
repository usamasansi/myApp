@extends('admin.layout')
@section('title', 'Pay with PayPal')
@section('content')

    <div class="max-w-lg mx-auto bg-white rounded-lg shadow p-8 mt-6">
        <h2 class="text-xl font-bold mb-2">{{ $payment->property_title }}</h2>
        <p class="text-gray-500 mb-4">{{ $payment->property_description }}</p>

        <div class="flex justify-between items-center bg-gray-50 rounded p-4 mb-6">
            <span class="text-gray-600">Amount</span>
            <span class="text-2xl font-bold text-green-600">
                ${{ number_format($payment->amount, 2) }}
            </span>
        </div>

        <div id="paypal-button-container"></div>

        {{-- Loading indicator while capture runs --}}
        <div id="paypal-loading" class="hidden text-center py-4">
            <p class="text-gray-500">Processing payment, please wait...</p>
        </div>

        <a href="{{ route('payment.index') }}" class="block text-center text-sm text-gray-400 mt-4 hover:text-gray-600">
            Cancel and go back
        </a>
    </div>

@endsection

@push('scripts')
    <script src="https://www.paypal.com/sdk/js?client-id={{ $paypalClientId }}&currency={{ $paypalCurrency }}"></script>
    <script>
        const PAYMENT_ID = {{ $payment->id }};
        const PAYMENT_AMOUNT = "{{ number_format($payment->amount, 2, '.', '') }}";
        const SAVE_ORDER_URL = "{{ route('paypal.save-order') }}";
        const CAPTURE_URL = "{{ route('paypal.capture') }}";
        const SUCCESS_URL = "{{ route('paypal.success') }}";
        const CSRF_TOKEN = "{{ csrf_token() }}";

        paypal.Buttons({

            // =============================================
            // STEP 1: Create order on PayPal
            // =============================================
            createOrder: function(data, actions) {
                return actions.order.create({
                    purchase_units: [{
                        invoice_id: String(PAYMENT_ID),
                        amount: {
                            value: PAYMENT_AMOUNT,
                            currency_code: "{{ $paypalCurrency }}"
                        }
                    }],
                    application_context: {
                        shipping_preference: 'NO_SHIPPING'
                    }
                }).then(function(paypalOrderId) {

                    // Save order ID to DB (best effort — capture doesn't depend on this)
                    fetch(SAVE_ORDER_URL, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': CSRF_TOKEN,
                        },
                        body: JSON.stringify({
                            payment_id: PAYMENT_ID,
                            paypal_order_id: paypalOrderId,
                        })
                    });

                    // Return immediately — don't await saveOrder
                    return paypalOrderId;
                });
            },

            // =============================================
            // STEP 2: User approved — capture server-side
            // =============================================
            onApprove: function(data, actions) {

                // ← Add this — check what order ID PayPal actually returns
                console.log('PayPal approved, orderID:', data.orderID);
                console.log('Our payment_id:', PAYMENT_ID);

                document.getElementById('paypal-button-container').classList.add('hidden');
                document.getElementById('paypal-loading').classList.remove('hidden');

                return fetch(CAPTURE_URL, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': CSRF_TOKEN,
                        },
                        body: JSON.stringify({
                            paypal_order_id: data.orderID,
                            payment_id: PAYMENT_ID,
                        })
                    })
                    .then(function(r) {
                        // ← Log raw response before parsing
                        const contentType = r.headers.get('content-type');
                        console.log('Response status:', r.status);
                        console.log('Response content-type:', contentType);

                        // If not JSON, read as text to see the actual error
                        if (!contentType || !contentType.includes('application/json')) {
                            return r.text().then(function(text) {
                                console.error('Non-JSON response:', text);
                                throw new Error('Server returned HTML error — check Laravel logs');
                            });
                        }
                        return r.json();
                    })
                    .then(function(response) {
                        console.log('Capture response:', response);
                        if (response.status === 'success') {
                            window.location.href = SUCCESS_URL + '?payment_id=' + response.payment_id;
                        } else {
                            throw new Error(response.message || 'Unknown error');
                        }
                    })
                    .catch(function(err) {
                        document.getElementById('paypal-loading').classList.add('hidden');
                        document.getElementById('paypal-button-container').classList.remove('hidden');
                        alert('Payment failed: ' + err.message);
                        console.error('Capture error:', err);
                    });
            },


            onCancel: function() {
                window.location.href = "{{ route('paypal.cancel') }}";
            },

            onError: function(err) {
                console.error('PayPal SDK error', err);
                alert('Something went wrong with PayPal. Please try again.');
            }

        }).render('#paypal-button-container');
    </script>
@endpush
