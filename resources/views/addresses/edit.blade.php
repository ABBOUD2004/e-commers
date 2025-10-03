@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">تعديل العنوان</h2>

    <form action="{{ route('addresses.update', $address->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="title" class="form-label">العنوان</label>
            <input type="text" class="form-control" id="title" name="title"
                   value="{{ old('title', $address->title) }}" required>
        </div>

        <div class="mb-3">
            <label for="type" class="form-label">النوع</label>
            <input type="text" class="form-control" id="type" name="type"
                   value="{{ old('type', $address->type) }}" required>
        </div>

        <div class="mb-3">
            <label for="street" class="form-label">الشارع</label>
            <input type="text" class="form-control" id="street" name="street"
                   value="{{ old('street', $address->street) }}" required>
        </div>

        <div class="mb-3">
            <label for="city" class="form-label">المدينة</label>
            <input type="text" class="form-control" id="city" name="city"
                   value="{{ old('city', $address->city) }}" required>
        </div>

        <div class="mb-3">
            <label for="zip" class="form-label">الرمز البريدي</label>
            <input type="text" class="form-control" id="zip" name="zip"
                   value="{{ old('zip', $address->zip) }}">
        </div>

        <div class="mb-3">
            <label for="phone" class="form-label">الهاتف</label>
            <input type="text" class="form-control" id="phone" name="phone"
                   value="{{ old('phone', $address->phone) }}" required>
        </div>

        <button type="submit" class="btn btn-primary">تحديث</button>
        <a href="{{ route('checkout.address') }}" class="btn btn-secondary">رجوع</a>
    </form>
</div>
@endsection
