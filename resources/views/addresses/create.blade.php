@extends('layouts.app')

@section('content')
<div class="container">
    <h2>إضافة عنوان جديد</h2>
    <form action="{{ route('addresses.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>العنوان</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>النوع</label>
            <input type="text" name="type" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>الشارع</label>
            <input type="text" name="street" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>المدينة</label>
            <input type="text" name="city" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>الرمز البريدي</label>
            <input type="text" name="zip" class="form-control">
        </div>
        <div class="mb-3">
            <label>الهاتف</label>
            <input type="text" name="phone" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-dark">حفظ</button>
    </form>
</div>
@endsection
