<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Product;
use App\Models\Cart;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }
    protected $policies = [
        Address::class => AddressPolicy::class,
    ];

    public function boot(): void
    {
        View::composer('*', function ($view) {
            $view->with('newProductsCount', Product::where('is_new', 1)->count());

            $cartCount = auth()->check() ? auth()->user()->cartItems()->sum('quantity') : 0;
            $view->with('cartCount', $cartCount);
        });

    }
}
