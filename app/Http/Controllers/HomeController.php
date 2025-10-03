<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Banner;

class HomeController extends Controller
{
    public function index()
    {

        $newArrival = Product::where('is_new', true)
            ->orderBy('created_at', 'desc')
            ->take(8)
            ->get();


        $bestseller = Product::where('is_bestseller', true)
            ->latest()
            ->take(8)
            ->get();


        $featured = Product::where('is_featured', true)
            ->latest()
            ->take(8)
            ->get();


        $products = Product::latest()->get();


        $newProductsCount = Product::where('is_new', true)->count();


        $categories = Category::all();


        $banners = Banner::all();


        return view('home', compact(
            'categories',
            'newArrival',
            'bestseller',
            'featured',
            'products',
            'newProductsCount',
            'banners'
        ));
    }
}
