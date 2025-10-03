<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Favorite;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{

    public function add($id)
    {
        $user = Auth::user();
        $product = Product::findOrFail($id);

        if ($user->favorites()->where('product_id', $product->id)->exists()) {
            return back()->with('info', 'المنتج موجود بالفعل في المفضلة ❤️');
        }

        $user->favorites()->attach($product->id);

        return back()->with('success', 'تم إضافة المنتج للمفضلة بنجاح ❤️');
    }


    public function remove($id)
    {
        $user = Auth::user();

        if (!$user->favorites()->where('product_id', $id)->exists()) {
            return back()->with('error', 'المنتج غير موجود في المفضلة');
        }

        $user->favorites()->detach($id);

        return back()->with('success', 'تم إزالة المنتج من المفضلة بنجاح 🗑️');
    }


    public function index()
    {
        $favorites = auth()->user()->favorites()->get();
        return view('favorites.index', compact('favorites'));
    }


    public function toggle($productId)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'يجب تسجيل الدخول أولاً'
            ], 401);
        }

        $product = Product::find($productId);
        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'المنتج غير موجود'
            ], 404);
        }

        if ($user->favorites()->where('product_id', $productId)->exists()) {
            $user->favorites()->detach($productId);
            $favorited = false;
        } else {
            $user->favorites()->attach($productId);
            $favorited = true;
        }

        $count = Favorite::where('product_id', $productId)->count();

        return response()->json([
            'success' => true,
            'count' => $count,
            'favorited' => $favorited
        ]);
    }
}
