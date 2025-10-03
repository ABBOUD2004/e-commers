<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller; // لازم تستورد الـ Controller الأساسي
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        // لو انت عايز تظهر الطلبات الخاصة باليوزر الحالي
        $orders = Auth::user()->orders()->with('items.product')->paginate(10);

        // لو دي صفحة الأدمن يبقى الأفضل تجيب كل الطلبات
        // $orders = Order::with('items.product', 'user')->paginate(10);

        return view('admin.orders.index', compact('orders'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $cartItems = CartItem::where('user_id', $user->id)->get();
        if ($cartItems->isEmpty()) {
            return redirect()->back()->with('error', 'سلة المشتريات فارغة.');
        }

        DB::beginTransaction();
        try {
            $order = Order::create([
                'user_id' => $user->id,
                'payment_method' => $request->payment_method,
                'status' => 'pending',
                'total' => $cartItems->sum(fn($item) => $item->quantity * $item->product->price),
            ]);

            foreach ($cartItems as $item) {
                $order->items()->create([
                    'product_id' => $item->product_id,
                    'quantity'   => $item->quantity,
                    'price'      => $item->product->price,
                ]);
            }

            CartItem::where('user_id', $user->id)->delete();

            DB::commit();
            return redirect()->route('orders.index')->with('success', 'تم إنشاء الطلب بنجاح.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'حدث خطأ أثناء إنشاء الطلب.');
        }
    }

    public function show(Order $order)
    {
        $user = auth()->user();

        // لو صفحة يوزر عادي
        if ($order->user_id !== $user->id) {
            abort(403, 'ليس لديك صلاحية للوصول لهذا الطلب.');
        }

        // لو صفحة أدمن فقط
        // return view('admin.orders.show', compact('order'));

        return view('admin.orders.show', compact('order'));
    }
}
