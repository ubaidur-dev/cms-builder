@extends('front.include.app')

@section('content')
    <script src="https://js.stripe.com/v3/"></script>

    <div class="container">
        <form id="payment-form" action="{{ route('checkout.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Shipping Address</label>
                <textarea name="address" class="form-control" required></textarea>
            </div>
            <div class="mb-3">
                <label>Phone Number</label>
                <input type="text" name="phone" class="form-control" required>
            </div>
            <div class="card p-3 mt-3">
                <h5 class="mb-3">Payment Information</h5>
                <div id="card-element"></div>
                <div id="card-errors" role="alert" class="text-danger mt-2"></div>
            </div>
            <input type="hidden" name="payment_intent_id" id="payment_intent_id">
            <button id="submit-button" class="btn btn-success my-4 text-center">Pay & Place Order</button>
        </form>
    </div>

    <script>
        const stripe = Stripe("{{ config('services.stripe.key') }}");
        const elements = stripe.elements();
        const cardElement = elements.create('card');
        cardElement.mount('#card-element');

        const form = document.getElementById('payment-form');

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const {
                paymentIntent,
                error
            } = await stripe.confirmCardPayment("{{ $clientSecret }}", {
                payment_method: {
                    card: cardElement,
                    billing_details: {
                        name: "{{ auth()->user()->name }}"
                    }
                }
            });

            if (error) {
                const errorElement = document.getElementById('card-errors');
                errorElement.textContent = error.message;
                document.getElementById('submit-button').disabled = false;
            } else {
                if (paymentIntent.status === 'succeeded') {
                    document.getElementById('payment_intent_id').value = paymentIntent.id;
                    form.submit();
                }
            }
        });
    </script>
@endsection
