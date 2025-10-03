<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use App\Models\Category;
use App\Models\Order;
use App\Models\Favorite;
use App\Models\Brand;
use App\Models\Memory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    // عرض كل المنتجات + إحصائيات
    public function index()
    {
        $products = Product::withCount('favorites')->latest()->paginate(10);
        $latestProducts = Product::latest()->take(5)->get();
        $latestUsers = User::latest()->take(5)->get();
        $productsCount = Product::count();
        $usersCount = User::count();
        $categories = Category::all();
        $ordersCount = Order::count();
        $salesTotal = Order::sum('total_price');
        $latestOrders = Order::with('user')->latest()->take(5)->get();
        $brands = Brand::all();
        $memories = Memory::all();

        return view('dashboard.products.index', compact(
            'products', 'productsCount', 'usersCount', 'ordersCount',
            'salesTotal', 'latestProducts', 'latestUsers', 'latestOrders',
            'categories', 'brands', 'memories'
        ));

    }

    // صفحة إنشاء منتج جديد
    public function create()
    {
        $categories = Category::all();
        return view('dashboard.products.create', compact('categories'));
    }

    // حفظ منتج جديد
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric',
            'old_price'   => 'nullable|numeric',
            'discount'    => 'nullable|numeric',
            'description' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        // ✅ رفع الصورة
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        // ✅ معالجة الـ checkboxes
        $validated['is_new']       = $request->has('is_new') ? 1 : 0;
        $validated['is_bestseller'] = $request->has('is_bestseller') ? 1 : 0;
        $validated['is_featured']   = $request->has('is_featured') ? 1 : 0;

        Product::create($validated);

        return redirect()->route('admin.products.index')->with('success', '🚀 تم إضافة المنتج بنجاح');
    }

    // صفحة تعديل المنتج
    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('dashboard.products.edit', compact('product', 'categories'));
    }

    // تحديث المنتج
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric',
            'old_price'   => 'nullable|numeric',
            'discount'    => 'nullable|numeric',
            'description' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // ✅ معالجة الصورة
        if ($request->hasFile('image')) {
            if ($product->image && $product->image != 'products/default.png') {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        // ✅ معالجة الـ checkboxes
        $validated['is_new']       = $request->has('is_new') ? 1 : 0;
        $validated['is_bestseller'] = $request->has('is_bestseller') ? 1 : 0;
        $validated['is_featured']   = $request->has('is_featured') ? 1 : 0;

        $product->update($validated);

        return redirect()->route('admin.products.index')->with('success', '✏️ تم تحديث المنتج بنجاح');
    }

    // حذف المنتج
    public function destroy(Product $product)
    {
        if ($product->image && $product->image != 'products/default.png') {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', '🗑️ تم حذف المنتج بنجاح');
    }

    // صفحة تفاصيل المنتج
    public function show(Product $product)
    {
        $product->loadCount('favorites');
        $userFavorite = Auth::check()
            ? Favorite::where('user_id', Auth::id())->where('product_id', $product->id)->exists()
            : false;

        return view('product-details', compact('product', 'userFavorite'));
    }
    
}
