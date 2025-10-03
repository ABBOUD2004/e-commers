<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    protected $fillable = ['user_id', 'product_id', 'quantity', 'price'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function store(Request $request)
{
    $request->validate([
        'payment_method' => 'required|string',

    ]);


    $cartItems = auth()->user()->cartItems;
    $total = $cartItems->sum(function($item) {
        return $item->quantity * $item->product->price;
    });

    $order = Order::create([
        'user_id' => auth()->id(),
        'payment_method' => $request->payment_method,
        'status' => 'pending',
        'total' => $total,
    ]);

    return redirect()->route('home')->with('success', 'تم إنشاء الطلب بنجاح');
}

}
