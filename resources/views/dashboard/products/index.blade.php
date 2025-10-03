@extends('layouts.app')

@section('content')
    <div class="container my-5">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3">
                <!-- Price -->
                <h6 class="fw-bold mb-3">Price</h6>
                <div class="d-flex gap-2 mb-3">
                    <input type="number" class="form-control" placeholder="From">
                    <input type="number" class="form-control" placeholder="To">
                </div>
                <input type="range" class="form-range" min="100" max="2000">

                <!-- Brand -->
                <h6 class="fw-bold mt-4 mb-2">Brand</h6>
                @foreach($brands as $brand)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="brand-{{ $brand->id }}">
                        <label class="form-check-label" for="brand-{{ $brand->id }}">
                            {{ $brand->name }}
                        </label>
                    </div>
                @endforeach

                <!-- Memory -->
                <h6 class="fw-bold mt-4 mb-2">Built-in memory</h6>
                @foreach($memories as $memory)
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="mem-{{ $memory->id }}">
                        <label class="form-check-label" for="mem-{{ $memory->id }}">
                            {{ $memory->size }}
                        </label>
                    </div>
                @endforeach

                <!-- More filters -->
                <h6 class="fw-bold mt-4 mb-2">Protection class</h6>
                <select class="form-select">
                    <option>All</option>
                    <option>IP67</option>
                    <option>IP68</option>
                </select>

                <h6 class="fw-bold mt-4 mb-2">Screen diagonal</h6>
                <select class="form-select">
                    <option>All</option>
                    <option>5.5” - 6.0”</option>
                    <option>6.1” - 6.5”</option>
                    <option>6.6” - 7.0”</option>
                </select>

                <h6 class="fw-bold mt-4 mb-2">Screen type</h6>
                <select class="form-select">
                    <option>All</option>
                    <option>OLED</option>
                    <option>AMOLED</option>
                    <option>IPS</option>
                </select>

                <h6 class="fw-bold mt-4 mb-2">Battery capacity</h6>
                <select class="form-select">
                    <option>All</option>
                    <option>3000 - 4000 mAh</option>
                    <option>4000 - 5000 mAh</option>
                    <option>5000+ mAh</option>
                </select>
            </div>

            <!-- Products -->
            <div class="col-md-9">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <p class="mb-0">Products Found: <strong>{{ $products->total() }}</strong></p>
                    <select class="form-select w-auto">
                        <option>By rating</option>
                        <option>By price</option>
                        <option>By newest</option>
                    </select>
                </div>

                <div class="row g-4">
                    @forelse($products as $product)
                        <div class="col-md-4">
                            <div class="product-card position-relative text-center p-3">
                                <!-- زرار القلب -->
                                <form action="{{ route('favorites.add', $product->id) }}" method="POST"
                                    class="position-absolute top-0 end-0 m-2">
                                    @csrf
                                    <button type="submit" class="btn btn-light rounded-circle shadow-sm">
                                        <i class="fa-regular fa-heart"></i>
                                    </button>
                                </form>

                                <!-- صورة المنتج -->
                                <div class="image-container mb-3">
                                    <a href="{{ route('products.show', $product->id) }}">
                                        <img src="{{ $product->main_image ? asset('storage/' . ltrim($product->main_image, '/')) : 'https://via.placeholder.com/200x200?text=No+Image' }}"
                                            onerror="this.src='https://via.placeholder.com/200x200?text=No+Image';"
                                            class="product-image" alt="{{ $product->name }}">
                                    </a>
                                </div>

                                <h6 class="fw-bold">{{ $product->name }}</h6>
                                <p class="text-muted">${{ number_format($product->price, 2) }}</p>
                                <a href="{{ route('products.show', $product->id) }}" class="btn btn-dark w-100">
                                    Buy Now
                                </a>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted">No products available</p>
                    @endforelse
                </div>

                <!-- Pagination -->
                <nav class="mt-4">
                    {{ $products->links('pagination::bootstrap-5') }}
                </nav>
            </div>
        </div>
    </div>

    <style>
        .product-card {
            border: 1px solid #eee;
            border-radius: 12px;
            transition: all .3s;
            background: #fff;
            height: 100%;
        }

        .product-card:hover {
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
            transform: translateY(-3px);
        }

        .image-container {
            width: 100%;
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .product-image {
            max-height: 100%;
            max-width: 100%;
            object-fit: contain;
            transition: transform .3s;
        }

        .product-image:hover {
            transform: scale(1.05);
        }
    </style>
@endsection