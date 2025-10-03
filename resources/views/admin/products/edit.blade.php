@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">✏️ Edit Product</h1>

    @php
        // فك تشفير JSON للألوان والسعات للعرض في الحقول
        $productColors = $product->colors ? implode(',', json_decode($product->colors, true) ?? []) : '';
        $productCapacities = $product->capacities ? implode(',', json_decode($product->capacities, true) ?? []) : '';
    @endphp

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Name -->
        <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}">
        </div>

        <!-- Price -->
        <div class="mb-3">
            <label class="form-label">Price (EGP)</label>
            <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price', $product->price) }}">
        </div>

        <!-- Old Price -->
        <div class="mb-3">
            <label class="form-label">Old Price (Optional)</label>
            <input type="number" step="0.01" name="old_price" class="form-control" value="{{ old('old_price', $product->old_price) }}">
        </div>

        <!-- Category -->
        <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="category_id" class="form-select">
                <option value="">-- Select Category --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Status -->
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="is_new" class="form-select">
                <option value="1" {{ $product->is_new ? 'selected' : '' }}>🆕 New</option>
                <option value="0" {{ !$product->is_new ? 'selected' : '' }}>Old</option>
            </select>
        </div>

        <!-- Colors -->
        <div class="mb-3">
            <label class="form-label">Colors (comma separated)</label>
            <input type="text" name="colors" class="form-control" value="{{ old('colors', $productColors) }}">
            <small class="text-muted">Example: red,blue,#000000</small>
        </div>

        <!-- Capacities -->
        <div class="mb-3">
            <label class="form-label">Capacities (comma separated)</label>
            <input type="text" name="capacities" class="form-control" value="{{ old('capacities', $productCapacities) }}">
            <small class="text-muted">Example: 64GB,128GB,256GB</small>
        </div>

        <!-- Main Image -->
        <div class="mb-3">
            <label class="form-label">Main Image</label>
            <input type="file" name="main_image" class="form-control">
            @if($product->main_image)
                <div class="mt-2">
                    <img src="{{ asset('storage/' . $product->main_image) }}" width="100" class="rounded border">
                </div>
            @endif
        </div>

        <!-- Additional Images -->
        <div class="mb-3">
            <label class="form-label">Additional Images</label>
            <input type="file" name="images[]" class="form-control" multiple>
            @if($product->images)
                @php $images = json_decode($product->images, true) ?? []; @endphp
                <div class="d-flex flex-wrap gap-2 mt-2">
                    @foreach($images as $img)
                        <img src="{{ asset('storage/' . $img) }}" width="80" height="80" class="rounded border" style="object-fit:cover;">
                    @endforeach
                </div>
            @endif
        </div>

        <button type="submit" class="btn btn-primary">💾 Update</button>
    </form>
</div>
@endsection
