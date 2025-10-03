<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\CartItem;

class OrderController extends Controller
{


    // حفظ طلب جديد من العميل
    public function store(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|string',
        ]);

        // جلب كل عناصر الكارت للمستخدم الحالي
        $cartItems = CartItem::where('user_id', auth()->id())->get();

        if ($cartItems->isEmpty()) {
            return redirect()->back()->with('error', 'سلة التسوق فارغة.');
        }

        // حساب المجموع الكلي
        $total = $cartItems->sum(function($item) {
            return $item->quantity * $item->product->price;
        });

        // إنشاء الطلب
        $order = Order::create([
            'user_id'        => auth()->id(),
            'payment_method' => $request->payment_method,
            'status'         => 'pending',
            'total'          => $total,
        ]);

        // مسح الكارت بعد إنشاء الطلب
        $cartItems->each->delete();

        return redirect()->route('home')->with('success', 'تم إنشاء الطلب بنجاح ✅');
    }

    // عرض تفاصيل طلب من قبل العميل
    public function show(Order $order)
    {
        $this->authorize('view', $order); // فقط صاحب الطلب أو admin
        return view('orders.show', compact('order'));
    }

    /**
     * ======================
     * دوال Admin
     * ======================
     */

    // عرض كل الطلبات للإدارة
    public function index()
    {
        $orders = Order::latest()->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    // قبول الطلب
public function approve(Order $order)
{
    $order->status = 'approved'; // أو الحالة المناسبة
    $order->save();

    return redirect()->route('orders.index')->with('success', 'Order approved successfully.');
}


    // رفض الطلب
    public function reject(Order $order)
    {
        $order->status = 'rejected';
        $order->save();

        return redirect()->route('admin.orders.index')
            ->with('error', '❌ Order rejected successfully!');
    }

    // حذف طلب
    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->back()->with('success', '🗑️ تم حذف الطلب بنجاح');
    }
}
