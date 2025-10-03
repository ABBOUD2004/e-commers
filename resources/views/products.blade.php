@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row">
        <!-- Sidebar Filters -->
        <div class="col-md-3">
            <form method="GET" action="{{ route('products.index') }}" id="filterForm">
                <!-- Search -->
                <div class="mb-4">
                    <h6 class="fw-bold mb-3">Search</h6>
                    <input type="text" name="search" class="form-control" placeholder="Search products..."
                           value="{{ request('search') }}" onchange="this.form.submit()">
                </div>

                <!-- Categories -->
                @if(isset($categories) && $categories->count() > 0)
                    <h6 class="fw-bold mt-4 mb-2">Categories</h6>
                    @foreach($categories as $category)
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="category" value="{{ $category->id }}"
                                   id="category-{{ $category->id }}"
                                   {{ request('category') == $category->id ? 'checked' : '' }}
                                   onchange="this.form.submit()">
                            <label class="form-check-label" for="category-{{ $category->id }}">
                                {{ $category->name }}
                            </label>
                        </div>
                    @endforeach
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="category" value=""
                               id="category-all" {{ !request('category') ? 'checked' : '' }}
                               onchange="this.form.submit()">
                        <label class="form-check-label" for="category-all">
                            All Categories
                        </label>
                    </div>
                @endif

                <!-- Storage (Memory) -->
                @if(isset($memories) && $memories->count() > 0)
                    <h6 class="fw-bold mt-4 mb-2">Storage</h6>
                    @foreach($memories as $memory)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="memories[]" value="{{ $memory->id }}"
                                   id="mem-{{ $memory->id }}"
                                   {{ in_array($memory->id, request('memories', [])) ? 'checked' : '' }}
                                   onchange="this.form.submit()">
                            <label class="form-check-label" for="mem-{{ $memory->id }}">
                                {{ $memory->size }}
                            </label>
                        </div>
                    @endforeach
                @endif

                <!-- Colors -->
                @if(isset($colors) && $colors->count() > 0)
                    <h6 class="fw-bold mt-4 mb-2">Colors</h6>
                    @foreach($colors as $color)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="colors[]" value="{{ $color->id }}"
                                   id="color-{{ $color->id }}"
                                   {{ in_array($color->id, request('colors', [])) ? 'checked' : '' }}
                                   onchange="this.form.submit()">
                            <label class="form-check-label" for="color-{{ $color->id }}">
                                <span style="background: {{ $color->hex }}; width:18px; height:18px; display:inline-block; border-radius:50%; border:1px solid #ccc; margin-right:6px;"></span>
                                {{ $color->name }}
                            </label>
                        </div>
                    @endforeach
                @endif

                <!-- More filters -->
                <h6 class="fw-bold mt-4 mb-2">Protection class</h6>
                <select name="protection" class="form-select" onchange="this.form.submit()">
                    <option value="">All</option>
                    <option value="IP67" {{ request('protection') == 'IP67' ? 'selected' : '' }}>IP67</option>
                    <option value="IP68" {{ request('protection') == 'IP68' ? 'selected' : '' }}>IP68</option>
                </select>

                <h6 class="fw-bold mt-4 mb-2">Screen diagonal</h6>
                <select name="screen_size" class="form-select" onchange="this.form.submit()">
                    <option value="">All</option>
                    <option value="5.5-6.0" {{ request('screen_size') == '5.5-6.0' ? 'selected' : '' }}>5.5” - 6.0”</option>
                    <option value="6.1-6.5" {{ request('screen_size') == '6.1-6.5' ? 'selected' : '' }}>6.1” - 6.5”</option>
                    <option value="6.6-7.0" {{ request('screen_size') == '6.6-7.0' ? 'selected' : '' }}>6.6” - 7.0”</option>
                </select>
            </form>
        </div>

        <!-- Products -->
        <div class="col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <p class="mb-0">Products Found: <strong>{{ $products->total() }}</strong></p>
                <form method="GET" action="{{ route('products.index') }}" class="d-flex align-items-center gap-2">
                    <!-- Preserve existing filters -->
                    @foreach(request()->except('sort') as $key => $value)
                        @if(is_array($value))
                            @foreach($value as $v)
                                <input type="hidden" name="{{ $key }}[]" value="{{ $v }}">
                            @endforeach
                        @else
                            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                        @endif
                    @endforeach

                    <label class="form-label mb-0 me-2">Sort by:</label>
                    <select name="sort" class="form-select w-auto" onchange="this.form.submit()">
                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Newest</option>
                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                        <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Name A-Z</option>
                    </select>
                </form>
            </div>

            <div class="row g-4">
                @forelse($products as $product)
                    <div class="col-md-4">
                        <div class="product-card position-relative text-center p-3">
                            <!-- Multiple Images -->
                            <div class="image-container mb-3">
                                @if($product->images && $product->images->count() > 0)
                                    <img src="{{ asset('storage/' . $product->images->first()->path) }}"
                                         class="product-image"
                                         alt="{{ $product->name }}">
                                @else
                                    <img src="{{ asset('storage/' . ($product->image ?? 'products/default.png')) }}"
                                         class="product-image"
                                         alt="{{ $product->name }}">
                                @endif
                            </div>

                            <h6 class="fw-bold">{{ $product->name }}</h6>
                            <div class="mb-2">
                                <span class="h6 text-dark">${{ $product->price }}</span>
                                @if($product->old_price && $product->old_price > $product->price)
                                    <small class="text-muted ms-2"><s>${{ $product->old_price }}</s></small>
                                @endif
                            </div>

                            <a href="{{ route('products.show', $product->id) }}" class="btn btn-outline-dark w-100">
                                View Details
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
    }
    .product-card:hover {
        box-shadow: 0 6px 20px rgba(0,0,0,0.08);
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
    }
</style>
@endsection
