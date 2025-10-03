<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminOrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('items.product')->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        return view('admin.orders.show', compact('order'));
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return back()->with('success', 'Order deleted successfully');
    }

    public function approve(Order $order)
    {
        $order->status = 'approved';
        $order->save();
        return back()->with('success', 'Order approved successfully');
    }

    public function reject(Order $order)
    {
        $order->status = 'rejected';
        $order->save();
        return back()->with('success', 'Order rejected successfully');
    }
}
