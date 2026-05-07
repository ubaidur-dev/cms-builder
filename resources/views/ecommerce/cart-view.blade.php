@extends('front.include.app')

@section('content')
    <div class="container my-5">
        <h2 class="mb-4">Your Shopping Cart</h2>
        @if ($cartItems->isEmpty())
            <div class="alert alert-info">Your cart is empty. <a href="/">Go Shopping</a></div>
        @else
            <div class="row">
                <div class="col-md-8">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th></th>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($cartItems as $item)
                                <tr data-id="{{ $item->id }}">
                                    <td>
                                        <img src="{{ $item->attributes->image ?? asset('images/default.jpg') }}"
                                            style="width: 80px; height: 80px; object-fit: cover;" alt="Product Image">
                                    </td>
                                    <td>
                                        <strong>{{ $item->name }}</strong><br>
                                        <small>{{ $item->attributes->details }}</small>
                                    </td>
                                    <td style="width: 100px;">
                                        <input type="number" class="form-control qty-input" value="{{ $item->quantity }}"
                                            min="1" data-id="{{ $item->id }}">
                                    </td>
                                    <td>${{ number_format($item->price * $item->quantity, 2) }}</td>
                                    <td>
                                        <a href="{{ route('cart.remove', $item->id) }}" class="text-muted">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="col-md-4">
                    <div class="card p-4 bg-light">
                        <h4>Summary</h4>
                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Total</span>
                            <strong class="h4">${{ number_format($cartTotal, 2) }}</strong>
                        </div>
                        <a href="{{ route('checkout.index') }}" class="btn btn-primary w-100 py-2">Proceed to Checkout</a>
                    </div>
                </div>
            </div>
        @endif
    </div>
    @push('scripts')
        <script>
            $(document).on('change', '.qty-input', function() {
                let id = $(this).data('id');
                let quantity = $(this).val();

                $.ajax({
                    url: "{{ route('cart.update') }}",
                    method: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        id: id,
                        quantity: quantity
                    },
                    success: function(response) {
                        window.location.reload();
                    }
                });
            });
        </script>
    @endpush
@endsection
