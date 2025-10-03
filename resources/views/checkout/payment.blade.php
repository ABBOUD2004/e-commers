@extends('layouts.app')

@section('content')
<div class="container my-5">

    {{-- خطوات الشيك اوت --}}
    <div class="d-flex justify-content-center mb-4">
        <div class="text-center mx-3 text-muted">
            <span>Step 1</span><br> Address
        </div>
        <div class="text-center mx-3 text-muted">
            <span>Step 2</span><br> Shipping
        </div>
        <div class="text-center mx-3 fw-bold text-dark">
            <span>Step 3</span><br> Payment
        </div>
    </div>

    <div class="row">
        {{-- Summary --}}
        <div class="col-md-5 mb-4">
            <div class="card p-3">
                <h5 class="mb-3">Summary</h5>

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <img src="https://via.placeholder.com/40" class="me-2" alt="">
                        Apple iPhone 14 Pro Max 128Gb
                    </div>
                    <strong>$1399</strong>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <img src="https://via.placeholder.com/40" class="me-2" alt="">
                        AirPods Max Silver
                    </div>
                    <strong>$549</strong>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <img src="https://via.placeholder.com/40" class="me-2" alt="">
                        Apple Watch Series 9 GPS 41mm
                    </div>
                    <strong>$399</strong>
                </div>

                <p class="mb-1"><strong>Address:</strong><br> 1131 Dusty Townline, Jacksonville, TX 40322</p>
                <p class="mb-3"><strong>Shipment method:</strong> Free</p>

                <div class="d-flex justify-content-between">
                    <span>Subtotal</span>
                    <strong>$2347</strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Estimated Tax</span>
                    <strong>$50</strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Estimated Shipping & Handling</span>
                    <strong>$29</strong>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <strong>Total</strong>
                    <strong>$2426</strong>
                </div>
            </div>
        </div>

        {{-- Payment --}}
        <div class="col-md-7">
            <h5 class="mb-3">Payment</h5>

            {{-- Tabs --}}
            <ul class="nav nav-tabs mb-3">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" href="#credit">Credit Card</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#paypal">PayPal</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#paypal-credit">PayPal Credit</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#cod">Cash on Delivery</a>
                </li>
            </ul>

            <div class="tab-content">
                {{-- Credit Card --}}
                <div class="tab-pane fade show active" id="credit">
                    <form action="{{ route('checkout.complete') }}" method="POST">
                        @csrf
                        <input type="hidden" name="payment_method" value="credit_card">
                        {{-- بيانات الكارت --}}
                        <div class="mb-3">
                            <input type="text" name="card_name" class="form-control" placeholder="Cardholder Name" required>
                        </div>
                        <div class="mb-3">
                            <input type="text" name="card_number" class="form-control" placeholder="Card Number" required>
                        </div>
                        <div class="row mb-3">
                            <div class="col">
                                <input type="text" name="exp_date" class="form-control" placeholder="Exp. Date" required>
                            </div>
                            <div class="col">
                                <input type="text" name="cvv" class="form-control" placeholder="CVV" required>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('checkout.shipping') }}" class="btn btn-outline-dark">Back</a>
                            <button type="submit" class="btn btn-dark">Pay</button>
                        </div>
                    </form>
                </div>

                {{-- PayPal --}}
                <div class="tab-pane fade" id="paypal">
                    <form action="{{ route('checkout.complete') }}" method="POST">
                        @csrf
                        <input type="hidden" name="payment_method" value="paypal">
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('checkout.shipping') }}" class="btn btn-outline-dark">Back</a>
                            <button type="submit" class="btn btn-dark">Pay with PayPal</button>
                        </div>
                    </form>
                </div>

                {{-- PayPal Credit --}}
                <div class="tab-pane fade" id="paypal-credit">
                    <form action="{{ route('checkout.complete') }}" method="POST">
                        @csrf
                        <input type="hidden" name="payment_method" value="paypal_credit">
                        <p>Use your PayPal Credit for installment payments.</p>
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('checkout.shipping') }}" class="btn btn-outline-dark">Back</a>
                            <button type="submit" class="btn btn-dark">Pay with PayPal Credit</button>
                        </div>
                    </form>
                </div>

                {{-- Cash on Delivery --}}
                <div class="tab-pane fade" id="cod">
                    <form action="{{ route('checkout.complete') }}" method="POST">
                        @csrf
                        <input type="hidden" name="payment_method" value="cash_on_delivery">
                        <p>Pay with cash upon delivery of your order.</p>
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('checkout.shipping') }}" class="btn btn-outline-dark">Back</a>
                            <button type="submit" class="btn btn-dark">Pay on Delivery</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
