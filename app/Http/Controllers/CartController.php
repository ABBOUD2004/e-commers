<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{

    public function index()
    {
        $cartItems = CartItem::with('product')
            ->where('user_id', Auth::id())
            ->get();

        return view('cart', compact('cartItems'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'nullable|integer|min:1'
        ]);

        $product = Product::findOrFail($request->product_id);

        $cartItem = CartItem::firstOrCreate(
            [
                'user_id' => Auth::id(),
                'product_id' => $product->id
            ],
            [
                'quantity' => 0,
                'price' => $product->price
            ]
        );

        $cartItem->quantity += $request->input('quantity', 1);
        $cartItem->price = $product->price;
        $cartItem->save();

        return back()->with('success', 'تمت إضافة المنتج إلى السلة ✅');
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cartItem = CartItem::where('user_id', Auth::id())->findOrFail($id);
        $cartItem->quantity = $request->input('quantity');
        $cartItem->save();

        return response()->json(['success' => true]);
    }


    public function remove($id)
    {
        $cartItem = CartItem::where('user_id', Auth::id())->findOrFail($id);
        $cartItem->delete();

        return response()->json(['success' => true]);
    }
    public function add(Request $request, Product $product)
{
    $cartItem = CartItem::where('user_id', Auth::id())
        ->where('product_id', $product->id)
        ->first();

    if ($cartItem) {
        // لو المنتج موجود بالفعل نزود الكمية
        $cartItem->quantity += 1;
        $cartItem->save();
    } else {
        // لو جديد نضيفه مع السعر
        CartItem::create([
            'user_id'   => Auth::id(),
            'product_id'=> $product->id,
            'quantity'  => 1,
            'price'     => $product->price, // 🟢 هنا السعر
        ]);
    }

    return redirect()->back()->with('success', 'تمت إضافة المنتج إلى السلة');
}
}
