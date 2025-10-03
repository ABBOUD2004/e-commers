<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\User;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        $productsCount = Product::count();
        $usersCount = User::count();
        $ordersCount = Order::count();
        $salesTotal = Order::sum('total');

        $latestProducts = Product::orderBy('created_at', 'desc')->limit(5)->get();
        $latestUsers = User::orderBy('created_at', 'desc')->limit(5)->get();
      $latestOrders = Order::with('user', 'items') // Use correct relationship name
    ->orderBy('created_at', 'desc')
    ->limit(5)
    ->get();
        $newArrivalsCount = Product::where('is_new', 1)->count();
        $bestsellersCount = Product::where('is_bestseller', 1)->count();
        $featuredCount = Product::where('is_featured', 1)->count();

        $lowStockCount = Product::where('quantity', '<', 5)->count();

        $totalRevenue = $salesTotal;
        $todayRevenue = Order::whereDate('created_at', today())->sum('total');
        $yesterdayRevenue = Order::whereDate('created_at', today()->subDay())->sum('total');

        $revenueGrowth = $yesterdayRevenue > 0
            ? round((($todayRevenue - $yesterdayRevenue) / $yesterdayRevenue) * 100, 2)
            : 0;

        $todayDrop = $todayRevenue < $yesterdayRevenue
            ? round((($yesterdayRevenue - $todayRevenue) / $yesterdayRevenue) * 100, 2)
            : 0;

        $completedOrders = Order::where('status', 'approved')->count();
        $pendingOrders = Order::where('status', 'pending')->count();

        $revenueLabels = [];
        $revenueData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = today()->subDays($i);
            $revenueLabels[] = $date->format('Y-m-d');
            $revenueData[] = Order::whereDate('created_at', $date)->sum('total');
        }

        $usersVisitsLabels = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
        $usersVisitsData = [120, 150, 180, 90, 200, 170, 140];

        return view('dashboard.index', compact(
            'productsCount',
            'usersCount',
            'ordersCount',
            'salesTotal',
            'latestProducts',
            'latestUsers',
            'latestOrders',
            'newArrivalsCount',
            'bestsellersCount',
            'featuredCount',
            'lowStockCount',
            'totalRevenue',
            'todayRevenue',
            'revenueGrowth',
            'todayDrop',
            'completedOrders',
            'pendingOrders',
            'revenueLabels',
            'revenueData',
            'usersVisitsLabels',
            'usersVisitsData'
        ));
    }

    public function newArrival()
    {
        $products = Product::where('is_new', 1)->get();
        return view('dashboard.products.index', compact('products'))
            ->with('section', 'New Arrival');
    }

    public function bestseller()
    {
        $products = Product::where('is_bestseller', 1)->get();
        return view('dashboard.products.index', compact('products'))
            ->with('section', 'Bestseller');
    }

    public function featured()
    {
        $products = Product::where('is_featured', 1)->get();
        return view('dashboard.products.index', compact('products'))
            ->with('section', 'Featured');
    }
}
