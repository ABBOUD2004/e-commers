@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">Order #{{ $order->id }}</h2>

    <!-- Order Info -->
    <div class="card shadow-sm p-4 mb-4">
        <h5 class="mb-3">📝 Order Information</h5>
        <p><strong>Status:</strong> {{ $order->status ?? '-' }}</p>
        <p><strong>Total:</strong> ${{ number_format($order->total, 2) ?? '-' }}</p>
        <p><strong>Created at:</strong> {{ $order->created_at?->format('Y-m-d H:i') ?? '-' }}</p>
    </div>

    <!-- Shipping Address -->
    <div class="card shadow-sm p-4 mb-4">
        <h5 class="mb-3">📍 Shipping Address</h5>
        <p><strong>Address:</strong> {{ $order->address ?? '-' }}</p>
        <p><strong>City:</strong> {{ $order->city ?? '-' }}</p>
        <p><strong>Zip:</strong> {{ $order->zip ?? '-' }}</p>
        @if(isset($order->phone))
            <p><strong>Phone:</strong> {{ $order->phone }}</p>
        @endif
        <p><strong>Shipping Method:</strong> {{ $order->shipping_method ?? '-' }}</p>
    </div>

    <!-- Payment Method -->
    <div class="card shadow-sm p-4 mb-4">
        <h5 class="mb-3">💳 Payment Method</h5>
        @if($order->card_name || $order->card_number)
            <p><strong>Card Name:</strong> {{ $order->card_name ?? '-' }}</p>
            <p><strong>Card Number:</strong> {{ $order->card_number ?? '-' }}</p>
            <p><strong>Exp Date:</strong> {{ $order->exp_date ?? '-' }}</p>
            <p><strong>CVV:</strong> {{ $order->cvv ?? '-' }}</p>
        @else
            <p>Not provided</p>
        @endif
    </div>

    <!-- Products in Order -->
    @if($order->products && $order->products->count())
        <div class="card shadow-sm p-4 mb-4">
            <h5 class="mb-3">🛒 Products</h5>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @php $grandTotal = 0; @endphp
                    @foreach($order->products as $product)
                        @php
                            $subtotal = $product->pivot->quantity * $product->price;
                            $grandTotal += $subtotal;
                        @endphp
                        <tr>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->pivot->quantity }}</td>
                            <td>${{ number_format($product->price, 2) }}</td>
                            <td>${{ number_format($subtotal, 2) }}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td colspan="3" class="text-end"><strong>Total:</strong></td>
                        <td><strong>${{ number_format($grandTotal, 2) }}</strong></td>
                    </tr>
                </tbody>
            </table>
        </div>
    @else
        <div class="card shadow-sm p-4 mb-4">
            <p>No products in this order.</p>
        </div>
    @endif

    <a href="{{ route('orders.index') }}" class="btn btn-secondary">Back to Orders</a>
</div>
@endsection
