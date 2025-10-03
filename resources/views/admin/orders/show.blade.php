@extends('layouts.app')

@section('content')
    <!-- Shipping Address -->
 <!-- Shipping Address -->
<div class="card shadow-sm p-4 mb-4">
    <h5 class="mb-3">📍 Shipping Address</h5>

    <p><strong>Address:</strong> {{ $order->address }}</p>
    <p><strong>City:</strong> {{ $order->city }}</p>
    <p><strong>Zip:</strong> {{ $order->zip }}</p>

    @if(isset($order->phone))
        <p><strong>Phone:</strong> {{ $order->phone }}</p>
    @endif

    <p><strong>Shipping Method:</strong> {{ $order->shipping_method }}</p>
</div>


@endsection
