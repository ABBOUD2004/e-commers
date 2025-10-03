<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\Product;
use App\Models\User;
use App\Models\Order;
use App\Models\Category;
use App\Models\Banner;

class DashboardController extends Controller
{

    public function index()
    {

        $productsCount = Product::count();
        $usersCount = User::count();
        $ordersCount = Order::count();
        $salesTotal = Order::sum('total');
        $categoriesCount = Category::count();
        $bannersCount = Banner::count();


        $products = Product::latest()->limit(10)->get();
        $latestProducts = Product::latest()->limit(5)->get();
        $latestUsers = User::latest()->limit(5)->get();
        $latestOrders = Order::with('user', 'items')->latest()->limit(5)->get();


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
        $todayDrop = ($yesterdayRevenue > 0 && $todayRevenue < $yesterdayRevenue)
            ? round((($yesterdayRevenue - $todayRevenue) / $yesterdayRevenue) * 100, 2)
            : 0;


        $itemsSold = 0;
        try {
            if (Schema::hasColumn('orders', 'quantity')) {
                $itemsSold = (int) Order::sum('quantity');
            } elseif (Schema::hasTable('order_items')) {
                $itemsSold = (int) DB::table('order_items')->sum('quantity');
            } else {

                $itemsSold = Order::with('items')->get()->sum(function ($o) {
                    return $o->items ? $o->items->sum('quantity') : 0;
                });
            }
        } catch (\Throwable $e) {
            $itemsSold = 0;
        }


        $pendingCount = Order::where('status', 'pending')->count();
        $approvedCount = Order::whereIn('status', ['approved', 'completed'])->count();
        $cancelledCount = Order::whereIn('status', ['cancelled', 'rejected'])->count();

        $ordersStatusData = [
            'pending' => $pendingCount,
            'approved' => $approvedCount,
            'cancelled' => $cancelledCount,
        ];


        $revenueLabels = [];
        $revenueData = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = today()->subDays($i);
            $revenueLabels[] = $d->format('D');
            $revenueData[] = (float) Order::whereDate('created_at', $d)->sum('total');
        }


        $usersVisitsLabels = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
        $usersVisitsData = [120, 250, 400, 180, 900, 800, 350];

        return view('dashboard.index', compact(
            'products',
            'productsCount',
            'usersCount',
            'ordersCount',
            'salesTotal',
            'categoriesCount',
            'bannersCount',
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
            'itemsSold',
            'ordersStatusData',
            'revenueLabels',
            'revenueData',
            'usersVisitsLabels',
            'usersVisitsData'
        ));
    }


    public function newArrival()
    {
        $products = Product::where('is_new', 1)->latest()->get();
        return view('dashboard.products.index', compact('products'))->with('section', 'New Arrival');
    }

    public function bestseller()
    {
        $products = Product::where('is_bestseller', 1)->latest()->get();
        return view('dashboard.products.index', compact('products'))->with('section', 'Bestseller');
    }

    public function featured()
    {
        $products = Product::where('is_featured', 1)->latest()->get();
        return view('dashboard.products.index', compact('products'))->with('section', 'Featured');
    }
}
