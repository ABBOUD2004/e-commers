@extends('layouts.admin')

@section('content')
    <div class="container py-4">
        <!-- Section Title -->
        <h2 class="mb-4 text-center fw-bold">
            🛍️ Products in <span class="text-primary">{{ ucfirst($category->name) }}</span>
        </h2>

        <!-- Products -->
        <div class="row">
            @forelse($products as $product)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm border-0 rounded-3">
                        <!-- Product Image -->
                        <div class="d-flex align-items-center justify-content-center bg-light" style="height:250px;">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}"
                                     class="img-fluid"
                                     alt="{{ $product->name }}"
                                     style="object-fit:contain; max-height:100%; max-width:100%;">
                            @else
                                <img src="{{ asset('images/no-image.png') }}"
                                     class="img-fluid"
                                     alt="No image"
                                     style="object-fit:contain; max-height:100%; max-width:100%;">
                            @endif
                        </div>

                        <!-- Product Details -->
                        <div class="card-body text-center">
                            <h5 class="card-title fw-semibold">{{ $product->name }}</h5>
                            <p class="card-text text-muted small">{{ Str::limit($product->description, 80) }}</p>
                            <p class="fw-bold fs-5 text-success">{{ number_format($product->price, 2) }} EGP</p>
                            <a href="{{ route('products.show', $product->id) }}" class="btn btn-dark w-100 rounded-pill">
                                View Product
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-warning text-center rounded-3 shadow-sm">
                        🚫 No products available in this category yet.
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-4 d-flex justify-content-center">
            {{ $products->links() }}
        </div>
    </div>
@endsection
