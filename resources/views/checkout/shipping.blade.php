@extends('layouts.app')

@section('content')
<div class="container my-5">

    {{-- خطوات الشيك اوت --}}
    <div class="d-flex justify-content-center mb-4">
        <div class="text-center mx-3 text-muted">
            <span>Step 1</span><br> Address
        </div>
        <div class="text-center mx-3 fw-bold text-dark">
            <span>Step 2</span><br> Shipping
        </div>
        <div class="text-center mx-3 text-muted">
            <span>Step 3</span><br> Payment
        </div>
    </div>

    {{-- form الشحن --}}
   <form action="{{ route('checkout.shipping.store') }}" method="POST">
    @csrf
    <div class="mx-auto" style="max-width:600px;">
        <h5 class="mb-3">Shipment Method</h5>

        <div class="card mb-3">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <input type="radio" name="shipping" value="free" checked>
                    <strong>Free</strong>
                    <p class="mb-0 text-muted">Regularly shipment</p>
                </div>
                <span class="text-muted">17 Oct, 2023</span>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <input type="radio" name="shipping" value="express">
                    <strong>$8.50</strong>
                    <p class="mb-0 text-muted">Get your delivery as soon as possible</p>
                </div>
                <span class="text-muted">1 Oct, 2023</span>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <input type="radio" name="shipping" value="schedule">
                    <strong>Schedule</strong>
                    <p class="mb-0 text-muted">Pick a date when you want to get your delivery</p>
                </div>
                <select name="schedule_date" class="form-select w-auto">
                    <option value="">Select Date</option>
                    <option>2 Oct, 2023</option>
                    <option>3 Oct, 2023</option>
                    <option>4 Oct, 2023</option>
                </select>
            </div>
        </div>

        {{-- أزرار التحكم --}}
        <div class="d-flex justify-content-between">
            <a href="{{ route('checkout.address') }}" class="btn btn-outline-dark">Back</a>
            <button type="submit" class="btn btn-dark">Next</button>
        </div>
    </div>
</form>

</div>
@endsection
