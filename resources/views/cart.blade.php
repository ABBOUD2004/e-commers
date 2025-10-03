@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <h2 class="mb-4">Shopping Cart</h2>

        <div class="row gy-4">
            <div class="col-lg-8">
                <div class="card border-0">
                    <div class="card-body">
                        <div id="cartItemsList">
                            @foreach($cartItems as $item)
                                @php
                                    $imagePath = $item->product->main_image
                                        && file_exists(storage_path('app/public/' . $item->product->main_image))
                                        ? asset('storage/' . ltrim($item->product->main_image, '/'))
                                        : 'https://via.placeholder.com/80x80?text=No+Image';
                                @endphp

                                <div class="cart-item d-flex align-items-center py-3" data-id="{{ $item->id }}"
                                    data-price="{{ $item->price }}">
                                    <img src="{{ $imagePath }}"
                                        onerror="this.onerror=null; this.src='https://via.placeholder.com/80x80?text=No+Image';"
                                        class="img-thumbnail" style="width:80px; height:80px; object-fit:contain;"
                                        alt="{{ $item->product->name }}">

                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <div class="fw-bold">{{ $item->product->name }}</div>
                                                <div class="text-muted small">{{ $item->product->sku }}</div>
                                            </div>

                                            <div class="text-end">
                                                <div class="fw-bold fs-5 text-dark">$<span
                                                        class="item-price">{{ number_format($item->price, 2) }}</span></div>
                                                <button class="btn btn-sm btn-link text-danger remove-item"
                                                    data-id="{{ $item->id }}" style="text-decoration:none;">
                                                    <i class="fa fa-times"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <div class="d-flex align-items-center gap-2 mt-3">
                                            <div class="input-group input-group-sm" style="width:120px;">
                                                <button class="btn btn-outline-secondary qty-decrease" type="button">−</button>
                                                <input type="text" class="form-control text-center qty-input"
                                                    value="{{ $item->quantity }}" data-id="{{ $item->id }}">
                                                <button class="btn btn-outline-secondary qty-increase" type="button">+</button>
                                            </div>

                                            <div class="ms-3 small text-muted">Each: ${{ number_format($item->price, 2) }}</div>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card p-4 shadow-sm">
                    <h5 class="mb-3">Order Summary</h5>

                    <div class="mb-3">
                        <label class="form-label small">Discount code / Promo code</label>
                        <input id="couponCode" class="form-control form-control-sm" placeholder="Code">
                    </div>

                    <div class="mb-3 d-flex gap-2">
                        <input id="bonusCard" class="form-control form-control-sm" placeholder="Enter Card Number">
                        <button id="applyBonus" class="btn btn-outline-secondary btn-sm">Apply</button>
                    </div>

                    <div class="mt-3 small text-muted mb-2">Summary</div>

                    <ul class="list-unstyled mb-3">
                        <li class="d-flex justify-content-between">
                            <span>Subtotal</span>
                            <strong>$<span id="subtotal">0.00</span></strong>
                        </li>
                        <li class="d-flex justify-content-between">
                            <span>Estimated Tax</span>
                            <span>$<span id="tax">0.00</span></span>
                        </li>
                        <li class="d-flex justify-content-between">
                            <span>Estimated shipping & Handling</span>
                            <span>$<span id="shipping">0.00</span></span>
                        </li>
                        <li class="d-flex justify-content-between mt-2 border-top pt-2">
                            <span>Total</span>
                            <strong>$<span id="total">0.00</span></strong>
                        </li>
                    </ul>

                    <a href="{{ route('checkout.payment') }}" id="checkoutBtn" class="btn btn-dark w-100 mb-2">
                        Checkout
                    </a>


                    <div class="text-center small text-muted">
                        <div>Secure payment</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .cart-item {
            gap: 18px;
        }

        .remove-item {
            font-size: 16px;
        }

        @media (max-width: 991.98px) {

            .col-lg-8,
            .col-lg-4 {
                max-width: 100%;
                flex: 0 0 100%;
            }
        }
    </style>

    <script>
        (function () {
            function toNumber(v) { return parseFloat(String(v).replace(/[^0-9.-]+/g, '')) || 0; }

            function updateTotals() {
                const items = document.querySelectorAll('.cart-item');
                let subtotal = 0;
                items.forEach(it => {
                    const price = toNumber(it.getAttribute('data-price'));
                    const qty = toNumber(it.querySelector('.qty-input').value);
                    subtotal += price * qty;
                });
                const tax = +(subtotal * 0.021).toFixed(2);
                const shipping = subtotal > 2000 ? 0 : 29;
                const total = +(subtotal + tax + shipping).toFixed(2);

                document.getElementById('subtotal').innerText = subtotal.toFixed(2);
                document.getElementById('tax').innerText = tax.toFixed(2);
                document.getElementById('shipping').innerText = shipping.toFixed(2);
                document.getElementById('total').innerText = total.toFixed(2);
            }

            document.addEventListener('DOMContentLoaded', function () {
                updateTotals();

                document.querySelectorAll('.qty-increase').forEach(btn => {
                    btn.addEventListener('click', function () {
                        const input = this.parentElement.querySelector('.qty-input');
                        let v = parseInt(input.value) || 0; v++; input.value = v;
                        fetch(`/cart/update/${input.dataset.id}`, {
                            method: 'PATCH',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                            body: JSON.stringify({ quantity: v })
                        }).then(res => res.json()).then(updateTotals);
                    });
                });

                document.querySelectorAll('.qty-decrease').forEach(btn => {
                    btn.addEventListener('click', function () {
                        const input = this.parentElement.querySelector('.qty-input');
                        let v = parseInt(input.value) || 1;
                        if (v > 1) v--; input.value = v;
                        fetch(`/cart/update/${input.dataset.id}`, {
                            method: 'PATCH',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                            body: JSON.stringify({ quantity: v })
                        }).then(res => res.json()).then(updateTotals);
                    });
                });

                document.querySelectorAll('.remove-item').forEach(btn => {
                    btn.addEventListener('click', function () {
                        if (!confirm('Remove this item from cart?')) return;
                        let id = this.dataset.id;
                        fetch(`/cart/remove/${id}`, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } })
                            .then(res => res.json()).then(() => {
                                this.closest('.cart-item').remove();
                                updateTotals();
                            });
                    });
                });

                document.getElementById('applyBonus').addEventListener('click', function (e) {
                    e.preventDefault();
                    const code = document.getElementById('couponCode').value.trim();
                    if (!code) { alert('Enter code'); return; }
                    let subtotal = toNumber(document.getElementById('subtotal').innerText);
                    if (code.toUpperCase() === 'SAVE10') {
                        const discount = +(subtotal * 0.1).toFixed(2);
                        subtotal -= discount;
                        alert('Coupon applied: -$' + discount.toFixed(2));
                        const tax = +(subtotal * 0.021).toFixed(2);
                        const shipping = subtotal > 2000 ? 0 : 29;
                        document.getElementById('subtotal').innerText = subtotal.toFixed(2);
                        document.getElementById('tax').innerText = tax.toFixed(2);
                        document.getElementById('shipping').innerText = shipping.toFixed(2);
                        document.getElementById('total').innerText = (subtotal + tax + shipping).toFixed(2);
                    } else alert('Invalid or unsupported coupon (try SAVE10)');
                });

                document.getElementById('checkoutBtn').addEventListener('click', function () {
                    alert('Checkout clicked — هنا ممكن تروح لصفحة الدفع أو تبعت البيانات للـ backend.');
                });
            });
        })();
    </script>
@endsection