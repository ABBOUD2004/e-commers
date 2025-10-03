@extends('layouts.app')

@section('content')
    <div class="container my-5">
        <h2 class="mb-4"><i class="bi bi-heart-fill text-danger"></i> Favorites</h2>
        <div class="row" id="favorites-container">
            @php $hasFavorites = false; @endphp
            @foreach($favorites as $product)
                @php $hasFavorites = true; @endphp
                <div class="col-md-3 mb-4 favorite-item-{{ $product->id }}">
                    <div class="card shadow border-0 h-100 rounded-4 overflow-hidden">
                        <div class="d-flex align-items-center justify-content-center bg-light" style="height:200px;">
                             @php
        // تحديد المسار الصحيح للصورة الرئيسية أو استخدام placeholder
        $imagePath = $product->main_image && file_exists(storage_path('app/public/' . $product->main_image))
            ? asset('storage/' . ltrim($product->main_image, '/'))
            : asset('images/no-image.png');
    @endphp

    <img src="{{ $imagePath }}"
         onerror="this.src='https://via.placeholder.com/200x200?text=No+Image';"
         class="img-fluid h-100"
         alt="{{ $product->name }}"
         style="object-fit:contain; max-height:300px; max-width:300px;">
                        </div>
                        <!-- Card Body -->
                        <div class="card-body text-center d-flex flex-column">
                            <h5 class="card-title fw-bold">{{ $product->name }}</h5>
                            <p class="text-muted small">{{ Str::limit($product->description, 70) }}</p>
                            <p class="fw-bold text-success fs-5">{{ number_format($product->price, 2) }} EGP</p>

                            <!-- Actions -->
                            <div class="mt-auto d-flex justify-content-between">
                                <!-- Remove Button -->
                                <form action="{{ route('favorites.remove', $product->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm px-3 rounded-pill"
                                        onclick="return confirm('Are you sure you want to remove this product from favorites?')">
                                        <i class="bi bi-trash me-1"></i> Remove
                                    </button>
                                </form>

                                <!-- View Button -->
                                <a href="{{ route('products.show', $product->id) }}"
                                    class="btn btn-primary btn-sm px-3 rounded-pill">
                                    <i class="bi bi-eye me-1"></i> View
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            @unless($hasFavorites)
                <div class="col-12">
                    <div class="alert alert-info text-center rounded-3 shadow-sm">
                        <i class="bi bi-info-circle"></i> No products in your favorites yet ✨
                    </div>
                </div>
            @endunless
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const buttons = document.querySelectorAll('.remove-favorite-btn');

            buttons.forEach(button => {
                button.addEventListener('click', function () {
                    const productId = this.dataset.id;

                    if (!confirm('Are you sure you want to remove this product from favorites?')) return;

                    fetch(`/favorites/remove/${productId}`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({ _method: 'DELETE' })
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                const item = document.querySelector(`.favorite-item-${productId}`);
                                if (item) item.remove();

                                if (document.querySelectorAll('#favorites-container .col-md-4').length === 0) {
                                    document.querySelector('#favorites-container').innerHTML = `
                                <div class="col-12">
                                    <div class="alert alert-info text-center rounded-3 shadow-sm">
                                        <i class="bi bi-info-circle"></i> No products in your favorites yet ✨
                                    </div>
                                </div>
                            `;
                                }
                            } else {
                                alert(data.message || 'An error occurred while removing the product.');
                            }
                        })
                        .catch(err => {
                            console.error(err);
                            alert('Network error.');
                        });
                });
            });
        });
    </script>
@endsection
