@extends('layouts.app')

@section('content')
    @include('layouts.navbar')
    <style>
        /* ==============================
                                   Global Reset & Base
                                ============================== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', 'SF Pro Display', sans-serif;
            background-color: #fdfdfd;
            color: #111;
            line-height: 1.6;
        }

        a {
            text-decoration: none;
            color: inherit;
            transition: color .3s ease;
        }

        img {
            max-width: 100%;
            height: auto;
            display: block;
        }

        /* ==============================
                                   HERO SECTION
                                ============================== */
        .hero-section {
            background: linear-gradient(120deg, #211C24, #2d2836),
                url("{{ asset('images/Iphone Image.png') }}") no-repeat right center;
            background-size: contain;
            /* غطي يمين السيكشن */
            background-attachment: fixed;
            /* يخليها ثابتة مع السكرول (اختياري) */
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            padding: 0 10%;
            color: #fff;
            position: relative;
            overflow: hidden;
        }

        .hero-img {
            margin-top: 110px;
        }

        .hero-section h4 {
            font-weight: 600;
            font-size: 22px;
            opacity: 0.75;
            margin-bottom: 12px;
            letter-spacing: 1px;
        }

        .hero-section h1 {
            font-weight: 300;
            font-size: 74px;
            line-height: 1.1;
            margin-bottom: 22px;
            letter-spacing: -1px;
        }

        .hero-section h1 span {
            font-weight: 700;
            background: linear-gradient(90deg, #ff8a00, #e52e71);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-section p {
            font-size: 18px;
            max-width: 600px;
            margin-bottom: 34px;
            opacity: 0.85;
        }

        .hero-btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 16px 48px;
            border: none;
            border-radius: 50px;
            color: #fff;
            background: linear-gradient(135deg, #ff8a00, #e52e71);
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 14px rgba(0, 0, 0, .25);
        }

        .hero-btn:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 18px rgba(0, 0, 0, .35);
        }

        /* ==============================
                                   PRODUCT CARD
                                ============================== */
        .product-card {
            display: flex;
            gap: 28px;
            align-items: center;
            border-radius: 20px;
            padding: 28px;
            min-height: 300px;
            background: #fff;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
            transition: transform .3s ease, box-shadow .3s ease;
            position: relative;
            overflow: hidden;
        }

        .product-card:hover {
            transform: translateY(-10px) scale(1.03);
            box-shadow: 0 14px 32px rgba(0, 0, 0, 0.15);
        }

        /* الصورة الرئيسية */
        .product-card>img.product-img {
            flex: 0 0 38%;
            max-width: 280px;
            width: 100%;
            max-height: 220px;
            object-fit: contain;
            transition: transform .3s ease;
        }

        .product-card:hover>img.product-img {
            transform: scale(1.05);
        }

        /* النصوص */
        .product-card>div {
            flex: 1;
            padding: 6px 10px;
        }

        /* صورة الماكبوك (ديكور إضافي) */
        .product-card.position-relative .macbook-img {
            max-width: 42%;
            position: absolute;
            right: 20px;
            bottom: 10px;
            object-fit: contain;
            pointer-events: none;
            max-height: 220px;
            opacity: .9;
        }

        /* موبايل و تابلت */
        @media (max-width: 992px) {
            .product-card {
                flex-direction: column;
                text-align: center;
                min-height: auto;
                padding: 20px;
            }

            .product-card>img.product-img,
            .product-card .macbook-img {
                position: static;
                max-width: 75%;
                margin: 0 auto 16px;
                max-height: 200px;
            }
        }

        /* ==============================
                                   BANNERS
                                ============================== */
        .banners {
            display: flex;
            flex-wrap: wrap;
            width: 100%;
            max-width: 1440px;
            margin: 70px auto;
            gap: 24px;
            padding: 0 20px;
        }

        .banner {
            position: relative;
            flex: 1;
            min-width: 320px;
            height: 460px;
            display: flex;
            align-items: flex-end;
            padding: 32px;
            border-radius: 14px;
            overflow: hidden;
            background: linear-gradient(135deg, #fafafa, #eaeaea);
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
            transition: transform .3s ease;
        }

        .banner:hover {
            transform: translateY(-8px);
        }

        .banner img.banner-img {
            position: absolute;
            top: -40px;
            left: 0;
            width: 100%;
            object-fit: cover;
            z-index: 1;
        }

        .banner-content {
            position: relative;
            z-index: 2;
            max-width: 280px;
            color: #111;
        }

        .banner h2 {
            font-size: 26px;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .banner p {
            font-size: 14px;
            color: #555;
            margin-bottom: 20px;
        }

        .banner-btn {
            padding: 12px 36px;
            border: none;
            border-radius: 40px;
            font-size: 15px;
            font-weight: 500;
            color: #fff;
            background: linear-gradient(135deg, #ff8a00, #e52e71);
            transition: .3s;
            box-shadow: 0 3px 10px rgba(0, 0, 0, .15);
        }

        .banner-btn:hover {
            transform: translateY(-4px);
        }

        /* ==============================
                                   Section Banners
                                ============================== */
        .section-banners {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin: 70px auto;
            padding: 0 20px;
        }

        .section-banners-card {
            position: relative;
            border-radius: 18px;
            height: 230px;
            overflow: hidden;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f5f5f5;
            transition: all 0.4s ease;
        }

        .section-banners-card::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.6), rgba(117, 95, 95, 0.2));
            z-index: 1;
            opacity: 0.7;
            transition: opacity 0.3s ease;
        }

        .section-banners-card:hover::before {
            opacity: 0.9;
        }

        .section-banners-content {
            position: relative;
            z-index: 2;
            text-align: center;
            color: #fff;
        }

        .section-banners-content h3 {
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .section-banners-btn {
            padding: 10px 24px;
            border: none;
            background: #fff;
            color: #111;
            font-weight: 600;
            border-radius: 25px;
            transition: all 0.3s ease;
        }

        .section-banners-btn:hover {
            background: #111;
            color: #fff;
            transform: translateY(-2px);
        }

        /* Example backgrounds */
        .section-banners-card:nth-child(1) {
            background: url('{{ asset("images/banner1.jpg") }}') center/cover no-repeat;
        }

        .section-banners-card:nth-child(2) {
            background: url('{{ asset("images/banner2.jpg") }}') center/cover no-repeat;
        }

        /* ==============================
                                   Promo Section
                                ============================== */
        .section-promo {
            position: relative;
            border-radius: 24px;
            margin: 90px auto;
            padding: 80px 20px;
            text-align: center;
            color: #fff;
            overflow: hidden;
            background: linear-gradient(135deg, #0f0f0f, #1a1a1a);
        }

        .section-promo::before {
            content: "";
            position: absolute;
            inset: 0;
            background: url('{{ asset("images/bg-pattern.png") }}') center/cover;
            opacity: 0.1;
        }

        .section-promo-content {
            max-width: 650px;
            margin: 0 auto;
            z-index: 2;
            position: relative;
        }

        .section-promo-content h1 {
            font-size: 52px;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .section-promo-content h1 span {
            color: #ff4747;
        }

        .section-promo-content p {
            font-size: 18px;
            margin-bottom: 28px;
            color: #ccc;
        }

        .section-promo-btn {
            padding: 14px 36px;
            background: #ff4747;
            border: none;
            color: #fff;
            font-weight: 700;
            border-radius: 35px;
            transition: all 0.3s ease;
            font-size: 16px;
            box-shadow: 0 5px 20px rgba(255, 71, 71, 0.4);
        }

        .section-promo-btn:hover {
            background: #e63e3e;
            transform: scale(1.05);
        }

        .section-promo .img-left,
        .section-promo .img-right {
            position: absolute;
            bottom: 0;
            width: 250px;
            opacity: 0.85;
            z-index: 1;
            transition: transform 0.4s ease;
        }

        .section-promo .img-left {
            left: 6%;
        }

        .section-promo .img-right {
            right: 6%;
        }

        .section-promo:hover .img-left,
        .section-promo:hover .img-right {
            transform: translateY(-10px);
        }

        @media (max-width: 768px) {

            .section-promo .img-left,
            .section-promo .img-right {
                display: none;
            }

            .section-promo-content h1 {
                font-size: 36px;
            }
        }

        /* ==============================
                                   Category Section
                                ============================== */
        .category-section {
            max-width: 1200px;
            margin: 80px auto;
            padding: 0 20px;
            font-family: 'Poppins', sans-serif;
        }

        .category-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
        }

        .category-top h2 {
            font-size: 26px;
            font-weight: 700;
        }

        .arrows {
            display: flex;
            gap: 12px;
        }

        .arrow {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #f5f5f5;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 16px;
            color: #555;
        }

        .arrow:hover {
            background: #ff4747;
            color: #fff;
            transform: scale(1.1);
        }

        .categories {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 25px;
        }

        .category-card {
            background: #fafafa;
            border: 1px solid #eee;
            border-radius: 14px;
            padding: 40px 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.04);
        }

        .category-card i {
            font-size: 32px;
            color: #ff4747;
            margin-bottom: 15px;
            transition: transform 0.3s ease;
        }

        .category-card p {
            font-size: 15px;
            font-weight: 500;
        }

        .category-card:hover {
            background: #fff;
            transform: translateY(-6px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        }

        .category-card:hover i {
            transform: scale(1.2);
        }

        @media (max-width: 768px) {
            .categories {
                display: flex;
                gap: 15px;
                overflow-x: auto;
                scroll-snap-type: x mandatory;
                padding-bottom: 10px;
            }

            .category-card {
                flex: 0 0 140px;
                scroll-snap-align: start;
            }

            .arrow {
                display: none;
            }
        }

        /* زر الشراء */
        #new-arrival .btn {
            border: none;
            border-radius: 30px;
            padding: 10px 0;
            font-weight: 600;
            background: #111;
            /* أسود */
            color: #fff;
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        #new-arrival .btn:hover {
            background: #222;
            /* أغمق شوية عند الهوفر */
            transform: translateY(-3px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
        }

        /* Tabs */
        #new-arrival .nav-tabs .nav-link {
            border: none;
            color: #555;
            font-size: 15px;
            transition: all 0.3s ease;
            border-radius: 30px;
            background: #f8f9fa;
            margin: 0 6px;
        }

        #new-arrival .nav-tabs .nav-link.active {
            background: #111;
            color: #fff;
        }

        /* Product Cards */
        .product-card {
            border-radius: 16px;
            transition: all 0.3s ease;
            text-align: center;
        }

        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
        }

        .product-card img {
            transition: transform 0.3s ease;
        }

        .product-card:hover img {
            transform: scale(1.05);
        }

        /* Button */
        #new-arrival .btn {
            border: none;
            border-radius: 30px;
            padding: 10px 0;
            font-weight: 600;
            background: #111;
            /* أسود */
            color: #fff;
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        #new-arrival .btn:hover {
            background: #222;
            /* أغمق شوية عند الهوفر */
            transform: translateY(-3px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
        }
    </style>









    <!-- ==============================
                             HERO SECTION
                    ============================== -->
    <section class="hero-section" data-aos="fade-up">
        <div class="container-fluid d-flex align-items-center justify-content-between px-5">
            <div class="hero-text" data-aos="fade-right">
                <h4>Pro. Beyond.</h4>
                <h1>IPhone 14 Pro</h1>
                <p>Created to change everything for the better. For everyone.</p>
                <div class="mt-4">
                    <a href="{{ route('products.index') }}" class="hero-btn" data-aos="zoom-in">Shop Now</a>
                </div>
            </div>
    <div class="hero-img d-none d-md-block" data-aos="fade-left">
    <img src="{{ asset('images/Iphone Image.png') }}" alt="iPhone 14 Pro">
</div>

        </div>
    </section>

    <section class="container-fluid py-5">
        <div class="row g-4">
            <!-- Left Side -->
            <div class="col-lg-6 d-flex flex-column gap-4">

                <!-- Playstation -->
                <div class="banner playstation d-flex align-items-center">
                    <div class="text">
                        <h1>Playstation 5</h1>
                        <p>Incredibly powerful CPUs, GPUs, and an SSD with integrated I/O will redefine your PlayStation
                            experience.</p>
                    </div>
                    <img src="{{ asset('images/ps5.png') }}" alt="Playstation 5" class="img-fluid">
                </div>

                <!-- Small Banners -->
                <div class="row g-4">
                    <!-- AirPods -->
                    <div class="col-md-6">
                        <div class="banner airpods d-flex flex-column justify-content-center align-items-center">
                            <div class="text">
                                <h2>Apple<br>AirPods <b>Max</b></h2>
                                <p>Computational audio. Listen, it’s powerful</p>
                            </div>
                            <img src="{{ asset('images/airpods.png') }}" alt="AirPods Max" class="img-fluid">
                        </div>
                    </div>

                    <!-- Vision Pro -->
                    <div class="col-md-6">
                        <div class="banner vision d-flex flex-column justify-content-center align-items-center">
                            <div class="text">
                                <h2>Apple<br>Vision <b>Pro</b></h2>
                                <p>An immersive way to experience entertainment</p>
                            </div>
                            <img src="{{ asset('images/visionpro.png') }}" alt="Vision Pro" class="img-fluid">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side -->
            <div class="col-lg-6">
                <div class="banner macbook d-flex flex-column justify-content-center h-100">
                    <div class="text">
                        <h1>Macbook <b>Air</b></h1>
                        <p>The new 15-inch MacBook Air makes room for more of what you love with a spacious Liquid Retina
                            display.</p>

                          <a href="{{ route('products.index') }}" class="btn btn-custom" data-aos="zoom-in">Shop Now</a>
                    </div>
                    <img src="{{ asset('images/macbook.png') }}" alt="Macbook Air" class="img-fluid">
                </div>
            </div>
        </div>
        <style>
            body {
                font-family: 'SF Pro Display', sans-serif;
                margin: 0;
            }

            .banner {
                position: relative;
                overflow: hidden;
                border-radius: 12px;
                padding: 2rem;
                height: 100%;
                min-height: 300px;
                /* ارتفاع افتراضي */
            }

            /* النص */
            .banner .text {
                position: relative;
                z-index: 2;
            }

            .banner h1 {
                font-size: 2.2rem;
                font-weight: 600;
            }

            .banner h2 {
                font-size: 1.6rem;
                font-weight: 500;
            }

            .banner p {
                color: #6c757d;
                font-size: 0.9rem;
                line-height: 1.5;
            }

            /* الصور */
            .banner img {
                position: absolute;
                bottom: 0;
                right: 1rem;
                max-height: 80%;
                /* الصورة تاخد 80% من البانر */
                width: auto;
                object-fit: contain;
            }

            /* تخصيص لكل بانر */
            .banner.playstation img {
                max-height: 90%;
                left: 0;
                right: auto;
            }

            .banner.macbook img {
                max-height: 85%;
                right: 2rem;
            }

            .banner.airpods img,
            .banner.vision img {
                max-height: 60%;
                bottom: 0;
                right: 50%;
                transform: translateX(50%);
            }

            /* خلفيات */
            .banner.playstation {
                background: #fff;
            }

            .banner.airpods {
                background: #ededed;
                text-align: center;
            }

            .banner.vision {
                background: #353535;
                color: #fff;
                text-align: center;
            }

            .banner.macbook {
                background: #ededed;
            }

            /* الزر */
            .btn-custom {
                border: 1px solid #000;
                border-radius: 6px;
                padding: 0.7rem 2rem;
                background: none;
                font-size: 1rem;
            }

            /* Responsiveness */
            @media (max-width: 992px) {
                .banner h1 {
                    font-size: 1.8rem;
                }

                .banner h2 {
                    font-size: 1.4rem;
                }

                .banner img {
                    max-height: 60%;
                }
            }

            @media (max-width: 576px) {
                .banner {
                    min-height: 250px;
                    padding: 1.5rem;
                }

                .banner img {
                    max-height: 50%;
                }

                .banner h1 {
                    font-size: 1.5rem;
                }

                .banner h2 {
                    font-size: 1.2rem;
                }
            }
        </style>

    </section>
    <!-- ==============================
                             CATEGORY SECTION
                    ============================== -->
    <section class="category-section py-5" data-aos="fade-up">
        <div class="category-top text-center mb-4">
            <h2>Browse By Category</h2>
        </div>
        <div class="categories d-flex flex-wrap justify-content-center gap-4">
            @forelse($categories as $cat)
                <a href="{{ route('admin.categories.show', $cat->id) }}"
                    class="category-card text-center p-3 border rounded shadow-sm text-decoration-none" data-aos="zoom-in">
                    <i class="fas fa-tag fa-2x mb-2"></i>
                    <p class="fw-semibold">{{ $cat->name }}</p>
                </a>
            @empty
                <p class="text-muted">No categories yet. Add from dashboard.</p>
            @endforelse
        </div>
    </section>


    <!-- ==============================
                             PRODUCTS SECTION (Tabs)
                    ============================== -->
    <section class="py-5" id="new-arrival" data-aos="fade-up">
        <div class="container">

            <!-- Tabs -->
            <ul class="nav nav-tabs justify-content-center mb-5 border-0">
                <li class="nav-item">
                    <a class="nav-link active fw-semibold px-4" data-bs-toggle="tab" href="#arrival">New Arrival</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-semibold px-4" data-bs-toggle="tab" href="#bestseller">Bestseller</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-semibold px-4" data-bs-toggle="tab" href="#featured">Featured</a>
                </li>
            </ul>

            <!-- Tabs Content -->
            <div class="tab-content">

                @php
                    $tabs = [
                        'arrival' => $newArrival,
                        'bestseller' => $bestseller,
                        'featured' => $featured
                    ];
                @endphp

             @foreach($tabs as $id => $products)
                <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="{{ $id }}">
                    <div class="row g-4">
                        @forelse($products as $product)
                            <div class="col-sm-6 col-md-4 col-lg-3" data-aos="zoom-in">
                                <div class="card h-100 border-0 shadow-sm p-3 product-card">
                                    <!-- Main Image -->
                                   <img src="{{ $product->main_image ? asset('storage/' . $product->main_image) : asset('images/default.png') }}"
                                        class="card-img-top mx-auto mb-3"
                                        style="max-height:180px; object-fit:contain;"
                                        alt="{{ $product->name }}">

                                    <div class="card-body d-flex flex-column">
                                        <h6 class="card-title fw-semibold mb-2">{{ $product->name }}</h6>
                                        <p class="fw-bold text-dark mb-3">
                                            @if(!empty($product->discount) && $product->discount > 0)
                                                <span class="text-decoration-line-through">{{ number_format($product->price, 2) }} EGP</span>
                                                {{ number_format($product->final_price, 2) }} EGP
                                            @else
                                                {{ number_format($product->price, 2) }} EGP
                                            @endif
                                        </p>
                                        @auth
                                            <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mt-auto">
                                                @csrf
                                                <button type="submit" class="btn btn-dark w-100">Add to Cart</button>
                                            </form>
                                        @else
                                            <a href="{{ route('login') }}" class="btn btn-dark w-100 mt-auto">Login to Add</a>
                                        @endauth
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <p class="text-center text-muted">No products found in this category.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            @endforeach
            </div>
        </div>
    </section>

    <!-- ==============================
                     BANNERS SECTION
                ============================== -->
    <!-- ==============================
                     BANNERS SECTION
                ============================== -->
    <section class="banners container-fluid px-4" role="banner">
        <div class="row g-3">
            @forelse($banners as $banner)
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="banner {{ $banner->bg_class ?? 'bg-white' }} position-relative text-start h-300"
                        data-aos="zoom-in">

                        <!-- Banner Image -->
                        <div class="banner-img-wrapper" style="width: 100%; height: 300px; overflow: hidden;">
                            <img src="{{ $banner->image ? Storage::url($banner->image) : asset('images/default.png') }}"
                                class="banner-img img-fluid" alt="{{ $banner->title }}"
                                style="width: 100%; height: 100%; object-fit: cover;" loading="lazy">
                        </div>


                        <!-- Banner Content -->
                        <div class="banner-content p-3">
                            <h5 class="banner-title {{ $banner->text_white ? 'text-white' : 'text-dark' }}">
                                {{ $banner->title }}
                            </h5>
                            <p class="banner-text">
                                {{ Str::limit($banner->description, 150) }}
                            </p>
                            <a href="{{ $banner->link ?? route('products.index') }}"
                                class="btn banner-btn {{ $banner->text_white ? 'btn-outline-light' : 'btn-outline-dark' }}"
                                @if($banner->link && !str_starts_with($banner->link, url('/'))) target="_blank"
                                rel="noopener noreferrer" @endif>
                                {{ $banner->button_text ?? 'Shop Now' }}
                            </a>
                        </div>

                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle me-2"></i>
                        No banners available at the moment.
                    </div>
                </div>
            @endforelse
        </div>
    </section>

    <style>
        /* ==============================
                   BANNERS SECTION
                ============================== */
        .banner {
            height: 300px;
            /* طول كبير للبانر */
            overflow: hidden;
            border-radius: 12px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.3s ease;
        }

        .banner:hover {
            transform: scale(1.03);
        }

        .banner-img-wrapper {
            height: 65%;
            /* الصورة تاخد جزء كبير من البانر */
            overflow: hidden;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
        }

        .banner-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .banner:hover .banner-img {
            transform: scale(1.1);
        }

        .banner-content {
            height: 35%;
            padding: 15px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .banner-title {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .banner-text {
            font-size: 0.95rem;
            margin-bottom: 12px;
        }

        .banner-btn {
            font-size: 0.9rem;
            padding: 8px 20px;
            border-radius: 30px;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .banner {
                height: 450px;
            }
        }

        @media (max-width: 576px) {
            .banner {
                height: 400px;
            }
        }
    </style>


    <!-- ==============================
                             PROMO SECTION
                    ============================== -->
    <section class="section-promo" data-aos="fade-up">
        <div class="section-promo-content">
            <h1>Big Summer <span>Sale</span></h1>
            <p>Commodo fames vitae vitae leo mauris in. Eu consequat.</p>

            <!-- Countdown -->
            <div id="countdown" class="mb-3 fw-bold fs-4 text-danger"></div>

            <a href="{{ route('products.index') }}" class="section-promo-btn">Shop Now</a>
        </div>
        <img src="{{ asset('images/image 18.png') }}" alt="Device Left" class="img-left">
        <img src="{{ asset('images/aaa.png') }}" alt="Device Right" class="img-right">
    </section>


@endsection

@push('styles')
    <style>
        .hero-btn,
        .banner-btn,
        .section-promo-btn {
            background: linear-gradient(45deg, #000, #444);
            color: #fff;
            border: none;
            padding: 12px 30px;
            border-radius: 30px;
            transition: 0.3s;
            font-weight: bold;
        }

        .hero-btn:hover,
        .banner-btn:hover,
        .section-promo-btn:hover {
            background: linear-gradient(45deg, #444, #000);
            transform: translateY(-3px) scale(1.05);
        }

        .banner-img {
            transition: transform 0.5s;
        }

        .banner:hover .banner-img {
            transform: scale(1.1) rotate(-2deg);
        }

        .section-promo {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            text-align: center;
            padding: 80px 20px;
            position: relative;
            overflow: hidden;
        }

        .section-promo span {
            color: #ff4d4d;
        }
    </style>
@endpush

@push('scripts')
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true
        });

        // Countdown Timer
        var countDownDate = new Date("Sep 30, 2025 23:59:59").getTime();
        var x = setInterval(function () {
            var now = new Date().getTime();
            var distance = countDownDate - now;
            if (distance < 0) {
                clearInterval(x);
                document.getElementById("countdown").innerHTML = "Offer Ended!";
            } else {
                var days = Math.floor(distance / (1000 * 60 * 60 * 24));
                var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                var seconds = Math.floor((distance % (1000 * 60)) / 1000);
                document.getElementById("countdown").innerHTML =
                    days + "d " + hours + "h " + minutes + "m " + seconds + "s ";
            }
        }, 1000);
    </script>
@endpush
