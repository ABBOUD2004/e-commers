
@extends('layouts.app')

@section('title', 'Blog')

@section('content')
<!-- Banner -->
<section class="bg-blue-600 py-16">
    <div class="container mx-auto text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Our Blog</h1>
        <p class="text-white text-lg md:text-xl">Latest news, articles, and tutorials</p>
    </div>
</section>

<!-- Blog Content -->
<section class="container mx-auto px-6 py-16 grid grid-cols-1 lg:grid-cols-4 gap-8">

    <!-- Main Articles -->
    <div class="lg:col-span-3 space-y-8">
        <!-- Article Card -->
        @for ($i = 1; $i <= 6; $i++)
        <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
            <img src="https://source.unsplash.com/random/800x400?sig={{ $i }}" alt="Blog Image" class="w-full h-64 object-cover">
            <div class="p-6">
                <h2 class="text-2xl font-bold mb-2">Blog Post Title {{ $i }}</h2>
                <p class="text-gray-600 mb-4">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quisque sit amet accumsan arcu. </p>
                <a href="#" class="inline-block bg-blue-600 text-white px-5 py-2 rounded-full hover:bg-blue-700 transition-colors">Read More</a>
            </div>
        </div>
        @endfor
    </div>

    <!-- Sidebar -->
    <div class="lg:col-span-1 space-y-8">
        <div class="bg-white rounded-2xl shadow-md p-6">
            <h3 class="text-xl font-bold mb-4">Recent Posts</h3>
            <ul class="space-y-3">
                @for ($i = 1; $i <= 5; $i++)
                <li>
                    <a href="#" class="flex items-center hover:text-blue-600 transition-colors">
                        <img src="https://source.unsplash.com/60x60?sig={{ $i+10 }}" alt="Thumb" class="w-16 h-16 object-cover rounded-lg mr-3">
                        <span class="font-medium">Blog Post Title {{ $i }}</span>
                    </a>
                </li>
                @endfor
            </ul>
        </div>

        <div class="bg-white rounded-2xl shadow-md p-6">
            <h3 class="text-xl font-bold mb-4">Categories</h3>
            <ul class="space-y-2">
                <li><a href="#" class="hover:text-blue-600 transition-colors">Tech</a></li>
                <li><a href="#" class="hover:text-blue-600 transition-colors">Business</a></li>
                <li><a href="#" class="hover:text-blue-600 transition-colors">Lifestyle</a></li>
                <li><a href="#" class="hover:text-blue-600 transition-colors">Travel</a></li>
            </ul>
        </div>
    </div>

</section>
@endsection
