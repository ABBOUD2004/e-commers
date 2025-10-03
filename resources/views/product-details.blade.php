@extends('layouts.app')

@section('styles')
    <style>
        /* ===== General Card & Hover Effects ===== */
        .product-card {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .product-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15) !important;
        }

        .product-card:hover .product-img {
            transform: scale(1.06);
        }

        .product-card:hover .product-overlay {
            opacity: 1 !important;
        }

        /* ===== Badges & Tabs ===== */
        .badge {
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .nav-tabs .nav-link {
            border: none;
            border-bottom: 3px solid transparent;
            color: #6c757d;
            font-weight: 500;
        }

        .nav-tabs .nav-link.active {
            background: none;
            border-bottom-color: #000;
            color: #000;
        }

        .nav-tabs .nav-link:hover {
            border-bottom-color: #000;
            color: #000;
        }

        /* ===== Breadcrumb Icon ===== */
        .breadcrumb-item+.breadcrumb-item::before {
            content: "›";
            font-weight: bold;
        }

        /* ===== Buttons (make primary black) ===== */
        .btn-primary {
            background-color: #000 !important;
            border-color: #000 !important;
            color: #fff !important;
            transition: all .2s ease;
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background-color: #222 !important;
            border-color: #222 !important;
            color: #fff !important;
        }

        .btn-outline-primary {
            color: #000 !important;
            border-color: #000 !important;
        }

        .btn-outline-primary:hover,
        .btn-outline-primary:focus {
            background-color: #000 !important;
            color: #fff !important;
        }

        /* ===== Wishlist small button ===== */
        .wishlist-btn {
            transition: all 0.25s ease;
        }

        .wishlist-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.12);
        }

        .wishlist-btn i {
            color: #c82333;
        }

        /* ===== Card body gradient & image shadow ===== */
        .card-body {
            background: linear-gradient(135deg, #fff 0%, #f8f9fa 100%);
        }

        .product-img {
            filter: drop-shadow(0 6px 18px rgba(0, 0, 0, 0.08));
            transition: transform 0.3s ease;
        }

        /* ===== Make sure image containers are fixed height and center images ===== */
        .img-frame {
            height: 500px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .img-frame img {
            max-height: 100%;
            max-width: 100%;
            object-fit: contain;
        }

        /* ===== Responsive tweaks ===== */
        @media (max-width: 991px) {
            .img-frame {
                height: 360px;
            }
        }

        @media (max-width: 576px) {
            .img-frame {
                height: 280px;
                padding: 10px;
            }
        }
        <style>
/* ===== General Card & Hover Effects ===== */
.product-card {
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    border: 1px solid rgba(0, 0, 0, 0.05);
}
.product-card:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15) !important;
}
.product-card:hover .product-img {
    transform: scale(1.06);
}

/* ===== Image & Carousel ===== */
.img-frame {
    height: 500px;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #f8f9fa;
}
.img-frame img {
    max-height: 100%;
    max-width: 100%;
    object-fit: contain;
    transition: all 0.3s ease;
}

/* ===== Color & Capacity Buttons ===== */
.color-btn {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    border: 2px solid #ddd;
    cursor: pointer;
    transition: all 0.2s ease;
}
.color-btn.active {
    border: 3px solid #000;
}

/* ===== Capacity Dropdown ===== */
.capacity-select {
    max-width: 150px;
}

/* ===== Responsive ===== */
@media (max-width: 991px) { .img-frame { height: 360px; } }
@media (max-width: 576px) { .img-frame { height: 280px; padding: 10px; } }
</style>
    </style>
@endsection

@section('content')
<div class="container py-5">
    <!-- Breadcrumbs -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb bg-light rounded p-3 mb-0">
            <li class="breadcrumb-item">
                <a href="{{ route('home') }}" class="text-decoration-none">
                    <i class="fas fa-home me-1"></i>Home
                </a>
            </li>
            @if($product->category)
            <li class="breadcrumb-item">
                <a href="{{ route('categories.show', $product->category->id) }}" class="text-decoration-none">
                    <i class="{{ $product->category->icon ?? 'fas fa-tag' }} me-1"></i>
                    {{ $product->category->name }}
                </a>
            </li>
            @endif
            <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
        </ol>
    </nav>


     <div class="row g-5">
        <!-- Image Column -->
        <div class="col-lg-6">
            <div class="position-relative">
                <!-- Badges -->
                <div class="position-absolute top-0 start-0 z-index-1 p-3">
                    @if($product->is_new)<span class="badge bg-success mb-2 d-block"><i class="fas fa-star me-1"></i>جديد</span>@endif
                    @if($product->is_bestseller)<span class="badge bg-warning text-dark mb-2 d-block"><i class="fas fa-fire me-1"></i>الأكثر مبيعاً</span>@endif
                    @if($product->is_featured)<span class="badge bg-primary mb-2 d-block"><i class="fas fa-crown me-1"></i>مميز</span>@endif
                    @if($product->old_price && $product->old_price > $product->price)
                        <span class="badge bg-danger mb-2 d-block">
                            <i class="fas fa-percent me-1"></i>
                            خصم {{ number_format((($product->old_price - $product->price)/$product->old_price)*100) }}%
                        </span>
                    @endif
                </div>

                <!-- Main Image -->
                <div class="text-center rounded p-3 img-frame">
                    <img id="mainProductImage"
                         src="{{ asset('storage/' . ($product->main_image ?? 'images/no-image.png')) }}"
                         alt="{{ $product->name }}"
                         onerror="this.src='https://via.placeholder.com/500x500?text=No+Image'">
                </div>


                  <!-- Additional Images Carousel -->
                @if($product->images)
                @php $images = json_decode($product->images, true) ?? []; @endphp
                @if(count($images))
                <div class="d-flex gap-2 mt-3 justify-content-center flex-wrap">
                    @foreach($images as $img)
                        <img src="{{ asset('storage/' . $img) }}"
                             class="img-thumbnail"
                             style="width:70px; height:70px; object-fit:contain; cursor:pointer;"
                             onclick="document.getElementById('mainProductImage').src=this.src;">
                    @endforeach
                </div>
                @endif
                @endif

                <!-- Color Selection -->
                @if($product->colors)
                @php $colors = json_decode($product->colors, true) ?? []; @endphp
                <div class="mt-3">
                    <label class="fw-bold">الألوان:</label>
                    <div class="d-flex gap-2 flex-wrap mt-1">
                        @foreach($colors as $color)
                        <div class="color-btn" style="background-color: {{ $color }};" onclick="selectColor(this)">
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Capacity Selection -->
                @if($product->capacities)
                @php $capacities = json_decode($product->capacities, true) ?? []; @endphp
                <div class="mt-3">
                    <label class="fw-bold">السعات:</label>
                    <select class="form-select capacity-select" id="capacitySelect">
                        @foreach($capacities as $cap)
                            <option value="{{ $cap }}">{{ $cap }}</option>
                        @endforeach
                    </select>
                </div>
                @endif
            </div>
        </div>

            <!-- Info Column -->
            <div class="col-lg-6">
                <!-- Category & Title -->
                <div class="mb-4">
                    @if($product->category)
                        <div class="mb-2">
                            <span class="badge bg-light text-dark border">
                                <i class="{{ $product->category->icon ?? 'fas fa-tag' }} me-1"></i>
                                {{ $product->category->name }}
                            </span>
                        </div>
                    @endif
                    <h1 class="fw-bold mb-0 display-6">{{ $product->name }}</h1>
                </div>

                <!-- Price Block -->
                <div class="mb-4 p-3 bg-light rounded">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <h2 class="text-dark fw-bold mb-0 fs-2">{{ number_format($product->price, 2) }} EGP</h2>
                        @if($product->old_price && $product->old_price > $product->price)
                            <div>
                                <span
                                    class="text-muted text-decoration-line-through fs-5">{{ number_format($product->old_price, 2) }}
                                    EGP</span>
                                <span class="badge bg-danger ms-2 fs-6">
                                    وفر {{ number_format($product->old_price - $product->price, 2) }} EGP
                                </span>
                            </div>
                        @endif
                    </div>
                    @if($product->old_price && $product->old_price > $product->price)
                        <small class="text-success fw-bold">
                            <i class="fas fa-tag me-1"></i>
                            خصم {{ number_format((($product->old_price - $product->price) / $product->old_price) * 100) }}%
                            - العرض محدود!
                        </small>
                    @endif
                </div>

                <!-- Description -->
                @if($product->description)
                    <div class="mb-4">
                        <h5 class="fw-bold mb-3">
                            <i class="fas fa-info-circle me-2 text-dark"></i>وصف المنتج
                        </h5>
                        <div class="bg-light p-3 rounded">
                            <p class="mb-0 lh-lg">{{ $product->description }}</p>
                        </div>
                    </div>
                @endif

                <!-- Features -->
                <div class="mb-4">
                    <h5 class="fw-bold mb-3">
                        <i class="fas fa-check-circle me-2 text-success"></i>مميزات المنتج
                    </h5>
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="d-flex align-items-center p-2 bg-light rounded">
                                <i class="fas fa-truck text-success me-2"></i>
                                <small class="fw-bold">شحن مجاني</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center p-2 bg-light rounded">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                <small class="fw-bold">متوفر في المخزن</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center p-2 bg-light rounded">
                                <i class="fas fa-shield-alt text-success me-2"></i>
                                <small class="fw-bold">ضمان سنة</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center p-2 bg-light rounded">
                                <i class="fas fa-undo text-success me-2"></i>
                                <small class="fw-bold">إرجاع مجاني</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Add to Cart / Favorite -->
                <div class="d-grid gap-3 mb-4">
                    <!-- Add to Cart (main form) -->
                    <form action="{{ route('cart.store') }}" method="POST"
                        onsubmit="this.querySelector('button[type=submit]').innerHTML='<i class=\'fa fa-spinner fa-spin me-2\'></i>جاري الإضافة...';">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="btn btn-primary btn-lg w-100 py-3">
                            <i class="fas fa-shopping-cart me-2"></i>
                            إضافة إلى السلة - {{ number_format($product->price, 2) }} EGP
                        </button>
                    </form>

                    <!-- Add to Favorites -->
                    <form action="{{ route('favorites.add', $product->id) }}" method="POST"
                        onsubmit="this.querySelector('button[type=submit]').innerHTML='<i class=\'fa fa-spinner fa-spin me-2\'></i>...';">
                        @csrf
                        <button type="submit" class="btn btn-outline-primary btn-lg w-100">
                            <i class="far fa-heart me-2"></i>إضافة إلى المفضلة
                        </button>
                    </form>
                </div>

                <!-- Extra Info Row -->
                <div class="border rounded p-3">
                    <div class="row g-3 text-center">
                        <div class="col-4">
                            <div class="border-end">
                                <i class="fas fa-box text-dark fa-lg mb-2 d-block"></i>
                                <small class="text-muted">SKU</small>
                                <div class="fw-bold small">#{{ $product->id }}</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="border-end">
                                <i class="fas fa-layer-group text-dark fa-lg mb-2 d-block"></i>
                                <small class="text-muted">الفئة</small>
                                <div class="fw-bold small">{{ $product->category->name ?? 'غير محدد' }}</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <i class="fas fa-tags text-dark fa-lg mb-2 d-block"></i>
                            <small class="text-muted">الحالة</small>
                            <div class="fw-bold small text-success">متوفر</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabs (description/shipping etc.) -->
        <div class="my-5">
            <ul class="nav nav-tabs" id="productTabs" role="tablist">
                @if($product->description)
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="description-tab" data-bs-toggle="tab" data-bs-target="#description"
                            type="button" role="tab">
                            <i class="fas fa-info-circle me-2"></i>تفاصيل المنتج
                        </button>
                    </li>
                @endif
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $product->description ? '' : 'active' }}" id="shipping-tab"
                        data-bs-toggle="tab" data-bs-target="#shipping" type="button" role="tab">
                        <i class="fas fa-truck me-2"></i>الشحن والإرجاع
                    </button>
                </li>
            </ul>

            <div class="tab-content mt-3">
                @if($product->description)
                    <div class="tab-pane fade show active" id="description" role="tabpanel">
                        <h5 class="fw-bold mb-4">
                            <i class="fas fa-file-alt me-2 text-dark"></i>وصف مفصل للمنتج
                        </h5>
                        <div class="bg-light p-4 rounded">
                            <p class="lh-lg mb-0">{!! nl2br(e($product->description)) !!}</p>
                        </div>
                    </div>
                @endif

                <div class="tab-pane fade {{ $product->description ? '' : 'show active' }}" id="shipping" role="tabpanel">
                    <h5 class="fw-bold mb-4">
                        <i class="fas fa-shipping-fast me-2 text-dark"></i>معلومات الشحن والإرجاع
                    </h5>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="border rounded p-3">
                                <h6 class="fw-bold text-success mb-3">
                                    <i class="fas fa-truck me-2"></i>الشحن المجاني
                                </h6>
                                <ul class="list-unstyled mb-0">
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i>شحن مجاني لجميع الطلبات
                                    </li>
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i>التوصيل خلال 2-3 أيام عمل
                                    </li>
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i>تتبع الطلب مجاناً</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3">
                                <h6 class="fw-bold text-info mb-3">
                                    <i class="fas fa-undo me-2"></i>سياسة الإرجاع
                                </h6>
                                <ul class="list-unstyled mb-0">
                                    <li class="mb-2"><i class="fas fa-check text-info me-2"></i>إرجاع مجاني خلال 30 يوم</li>
                                    <li class="mb-2"><i class="fas fa-check text-info me-2"></i>استرداد كامل للمبلغ</li>
                                    <li class="mb-2"><i class="fas fa-check text-info me-2"></i>لا توجد رسوم إضافية</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <!-- Related Products -->
@if(isset($relatedProducts) && count($relatedProducts))
    <div class="my-5 mx-auto" style="max-width: 1200px;">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h4 class="fw-bold mb-0">
                <i class="fas fa-heart me-2 text-danger"></i>منتجات قد تعجبك
            </h4>
            <a href="{{ route('products.index') }}" class="btn btn-outline-primary">
                عرض المزيد <i class="fas fa-arrow-left ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            @foreach($relatedProducts as $related)
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="card product-card h-100 border-0 shadow-lg rounded-3 overflow-hidden">
                        <!-- image area -->
                        <div class="position-relative overflow-hidden bg-light">
                            <img
                                src="{{ $related->main_image ? asset('storage/' . $related->main_image) : asset('images/default.png') }}"
                                class="card-img-top product-img mx-auto"
                                alt="{{ $related->name }}"
                                style="height: 220px; object-fit: contain; padding: 15px;"
                                onerror="this.src='https://via.placeholder.com/220x220?text=No+Image'">
                        </div>

                        <!-- Product info -->
                        <div class="card-body text-center">
                            <h6 class="card-title mb-2">{{ $related->name }}</h6>
                            <p class="text-primary fw-bold">{{ number_format($related->price, 2) }} جنيه</p>
                        </div>
                    </div>
                </div>

        </div>
    </div>




                                        <!-- overlay appear on hover -->
                                        <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-10 opacity-0 product-overlay d-flex align-items-center justify-content-center"
                                            style="transition: opacity 0.3s ease;">
                                            <a href="{{ route('products.show', $related->id) }}"
                                                class="btn btn-light btn-sm rounded-pill px-3">
                                                <i class="fas fa-eye me-1"></i>عرض سريع
                                            </a>
                                        </div>

                                        <!-- discount & new badges -->
                                        <div class="position-absolute top-0 start-0 p-2">
                                            @if($related->old_price && $related->old_price > $related->price)
                                                <span class="badge bg-danger rounded-pill px-2 py-1 mb-1 d-block">
                                                    <i class="fas fa-percent me-1"></i>
                                                    خصم
                                                    {{ number_format((($related->old_price - $related->price) / $related->old_price) * 100) }}%
                                                </span>
                                            @endif
                                            @if($related->is_new)
                                                <span class="badge bg-success rounded-pill px-2 py-1 mb-1 d-block">
                                                    <i class="fas fa-star me-1"></i>جديد
                                                </span>
                                            @endif
                                        </div>

                                        <!-- wishlist small form -->
                                        <div class="position-absolute top-0 end-0 p-2">
                                            <form action="{{ route('favorites.add', $related->id) }}" method="POST"
                                                onsubmit="this.querySelector('button').innerHTML='<i class=\'fa fa-spinner fa-spin\'></i>'; ">
                                                @csrf
                                                <button class="btn btn-light btn-sm rounded-circle p-2 shadow-sm wishlist-btn"
                                                    style="width: 38px; height: 38px;" type="submit">
                                                    <i class="far fa-heart"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>

                                    <!-- content -->
                                    <div class="card-body p-3 d-flex flex-column text-center">
                                        <h6 class="card-title fw-bold mb-2 text-dark text-center"
                                            style="min-height: 40px; line-height: 1.3;">
                                            {{ Str::limit($related->name, 35) }}
                                        </h6>

                                        <div class="mb-3 mt-auto text-center">
                                            <div class="d-flex align-items-center justify-content-center gap-2 flex-wrap">
                                                <span class="h5 text-dark fw-bold mb-0">{{ number_format($related->price, 2) }} EGP</span>
                                                @if($related->old_price && $related->old_price > $related->price)
                                                    <small
                                                        class="text-muted text-decoration-line-through">{{ number_format($related->old_price, 2) }}
                                                        EGP</small>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="d-grid gap-2">
                                            <a href="{{ route('products.show', $related->id) }}"
                                                class="btn btn-primary btn-sm rounded-pill">
                                                <i class="fas fa-eye me-1"></i>عرض التفاصيل
                                            </a>

                                            <form action="{{ route('cart.store') }}" method="POST"
                                                onsubmit="this.querySelector('button').innerHTML='<i class=\'fa fa-spinner fa-spin me-2\'></i>جاري الإضافة...';">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $related->id }}">
                                                <input type="hidden" name="quantity" value="1">
                                                <button type="submit" class="btn btn-outline-primary btn-sm rounded-pill">
                                                    <i class="fas fa-shopping-cart me-1"></i>إضافة للسلة
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                </div>
            </div>
        @endif

    <!-- Additional Details Accordion -->
    <div class="my-5">
        <h4 class="fw-bold mb-4">
            <i class="fas fa-info-circle me-2 text-dark"></i>تفاصيل إضافية عن المنتج
        </h4>

        <div class="accordion" id="productDetailsAccordion">
            <!-- Specifications -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingOne">
                    <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                        <i class="fas fa-cogs me-2 text-secondary"></i>المواصفات التقنية
                    </button>
                </h2>
                <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
                    data-bs-parent="#productDetailsAccordion">
                    <div class="accordion-body">
                        @if($product->specifications)
                            {{-- حاولنا نعرض أي HTML / نص محفوظ في الحقل --}}
                            <div class="bg-light p-3 rounded">
                                {!! $product->specifications !!}
                            </div>
                        @else
                            <p class="mb-0 text-muted">لا توجد مواصفات مفصلة لهذا المنتج حالياً.</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Shipping & Returns -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingTwo">
                    <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                        <i class="fas fa-shipping-fast me-2 text-secondary"></i>الشحن والإرجاع
                    </button>
                </h2>
                <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                    data-bs-parent="#productDetailsAccordion">
                    <div class="accordion-body">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="border rounded p-3">
                                    <h6 class="fw-bold text-success mb-3">
                                        <i class="fas fa-truck me-2"></i>الشحن
                                    </h6>
                                    <ul class="list-unstyled mb-0">
                                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>شحن مجاني لجميع
                                            الطلبات فوق 500 EGP</li>
                                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>التوصيل خلال 2-3 أيام
                                            عمل</li>
                                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>التتبع متاح حتى باب
                                            المنزل</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="border rounded p-3">
                                    <h6 class="fw-bold text-info mb-3">
                                        <i class="fas fa-undo me-2"></i>سياسة الإرجاع
                                    </h6>
                                    <ul class="list-unstyled mb-0">
                                        <li class="mb-2"><i class="fas fa-check text-info me-2"></i>إرجاع مجاني خلال 30 يوم
                                        </li>
                                        <li class="mb-2"><i class="fas fa-check text-info me-2"></i>استرداد كامل للمبلغ بعد
                                            الفحص</li>
                                        <li class="mb-2"><i class="fas fa-check text-info me-2"></i>شروط بسيطة لاستبدال
                                            المنتج</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Reviews (placeholder) -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingThree">
                    <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                        <i class="fas fa-star me-2 text-secondary"></i>التقييمات والمراجعات
                    </button>
                </h2>
                <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree"
                    data-bs-parent="#productDetailsAccordion">
                    <div class="accordion-body">
                        <p class="mb-0 text-muted">لا توجد تقييمات بعد. كن أول من يشارك رأيه!</p>
                        {{-- هنا تقدر تضيف نظام تقييم / نموذج إضافة مراجعة لو عندك الـ backend جاهز --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
@endsection

@section('scripts')
    <script>
        // Small helper: prevent double submit or show spinner on any form with data-spinner attribute
        document.addEventListener('submit', function (e) {
            const form = e.target;
            if (!form || !form.matches) return;
            if (form.dataset.spinner === "true") {
                const btn = form.querySelector('button[type="submit"]');
                if (btn) {
                    btn.disabled = true;
                    btn.innerHTML = '<i class="fa fa-spinner fa-spin me-2"></i>جاري المعالجة...';
                }
            }
        }, true);

        // Automatically mark forms that should show spinner (we used inline onsubmit, but this is backup)
        document.querySelectorAll('form').forEach(f => {
            // if form has attribute onsubmit already, don't overwrite
            if (!f.hasAttribute('onsubmit')) {
                // add data attribute for generic spinner behaviour on submit
                // but only for cart/favorite actions
                const action = f.getAttribute('action') || '';
                if (action.includes('/cart') || action.includes('/favorites') || action.includes('cart.store') || action.includes('favorites.add')) {
                    f.dataset.spinner = "true";
                }
            }
        });
        function selectColor(el){
    // remove active class from all
    document.querySelectorAll('.color-btn').forEach(b=>b.classList.remove('active'));
    el.classList.add('active');

    // Optionally: change main image based on color logic
    // Example: if you have images named like color-hex.jpg or stored mapping
}
    </script>
@endsection
