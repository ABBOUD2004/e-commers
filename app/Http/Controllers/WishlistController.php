<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class WishlistController extends Controller
{

    public function index()
    {
        $favorites = Wishlist::with('product')
            ->where('user_id', Auth::id())
            ->get()
            ->pluck('product');

        return view('wishlist.index', compact('favorites'));
    }

    /**
     * إضافة منتج إلى المفضلة
     */
    public function store($id)
    {
        $product = Product::findOrFail($id);

        Wishlist::firstOrCreate([
            'user_id'    => Auth::id(),
            'product_id' => $product->id,
        ]);


        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'تمت إضافة المنتج للمفضلة ❤️'
            ]);
        }


        return back()->with('success', '✅ تمت إضافة المنتج إلى المفضلة');
    }

    public function destroy($id)
    {
        $item = Wishlist::where('user_id', Auth::id())
            ->where('product_id', $id)
            ->first();

        if ($item) {
            $item->delete();

            if (request()->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => '❌ تمت إزالة المنتج من المفضلة'
                ]);
            }

            return back()->with('success', '❌ تمت إزالة المنتج من المفضلة');
        }

        if (request()->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'المنتج غير موجود في المفضلة'
            ]);
        }

        return back()->with('error', '⚠️ المنتج غير موجود في المفضلة');
    }
}
