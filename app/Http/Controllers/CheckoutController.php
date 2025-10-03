<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Models\CartItem;

class CheckoutController extends Controller
{
    /**
     * =======================
     * 1. ADDRESS STEP
     * =======================
     */
    public function address()
    {
        $addresses = Address::where('user_id', auth()->id())->get();
        return view('checkout.address', compact('addresses'));
    }

    public function storeAddress(Request $request)
    {
        if ($request->has('selected_address_id')) {
            $address = Address::where('id', $request->selected_address_id)
                              ->where('user_id', auth()->id())
                              ->firstOrFail();

            session()->put('checkout.address', $address->toArray());

            return redirect()->route('checkout.shipping')
                ->with('success', 'Address selected, please choose your shipping method.');
        }

        // إضافة عنوان جديد
        $request->validate([
            'title'  => 'required|string|max:255',
            'type'   => 'required|string|max:50',
            'street' => 'required|string|max:255',
            'city'   => 'required|string|max:100',
            'zip'    => 'required|string|max:20',
            'phone'  => 'required|string|max:20',
        ]);

        $address = auth()->user()->addresses()->create($request->all());
        session()->put('checkout.address', $address->toArray());

        return redirect()->route('checkout.shipping')
            ->with('success', 'Address added successfully, please choose your shipping method.');
    }

    /**
     * =======================
     * 2. SHIPPING STEP
     * =======================
     */
    public function shipping()
    {
        if (!session()->has('checkout.address')) {
            return redirect()->route('checkout.address')
                ->with('error', 'Please add your address first.');
        }

        return view('checkout.shipping');
    }

    public function storeShipping(Request $request)
    {
        $request->validate([
            'shipping' => 'required|string',
            'schedule_date' => 'nullable|string',
        ]);

        session(['checkout.shipping' => $request->input('shipping')]);

        if ($request->input('shipping') == 'schedule') {
            session(['checkout.schedule_date' => $request->input('schedule_date')]);
        }

        return redirect()->route('checkout.payment')
            ->with('success', 'Shipping method selected, please enter your payment details.');
    }

    /**
     * =======================
     * 3. PAYMENT STEP
     * =======================
     */
    public function payment()
    {
        if (!session()->has('checkout.address')) {
            return redirect()->route('checkout.address');
        }
        if (!session()->has('checkout.shipping')) {
            return redirect()->route('checkout.shipping');
        }

        return view('checkout.payment');
    }

    /**
     * =======================
     * 4. CONFIRM STEP
     * =======================
     */
    public function confirm()
    {
        $address  = session('checkout.address');
        $shipping = session('checkout.shipping');

        if (!$address || !$shipping) {
            return redirect()->route('checkout.address')
                ->with('error', 'Please complete checkout steps.');
        }

        return view('checkout.confirm', compact('address', 'shipping'));
    }

    /**
     * =======================
     * 5. COMPLETE ORDER
     * =======================
     */
    public function completeOrder(Request $request)
    {
        $address  = session('checkout.address');
        $shipping = session('checkout.shipping');

        if (!$address || !$shipping) {
            return redirect()->route('checkout.address')
                ->with('error', 'Please complete checkout steps.');
        }

        // بيانات الدفع
        $payment = [
            'method'      => $request->payment_method,
            'card_name'   => $request->card_name ?? null,
            'card_number' => $request->card_number ?? null,
            'exp_date'    => $request->exp_date ?? null,
            'cvv'         => $request->cvv ?? null,
        ];

        // حساب الـ total من cart_items
        $subtotal = CartItem::where('user_id', auth()->id())
            ->sum(\DB::raw('price * quantity')); // مجموع كل المنتجات

        $tax = $subtotal * 0.02; // مثال: 2% ضريبة
        $shippingFee = $shipping === 'express' ? 50 : 0; // مثال: شحن سريع 50$

        $total = $subtotal + $tax + $shippingFee;

        // إنشاء الأوردر
        Order::create([
            'user_id'         => auth()->id(),
            'address'         => $address['street'] ?? '',
            'city'            => $address['city'] ?? '',
            'zip'             => $address['zip'] ?? '',
            'phone'           => $address['phone'] ?? '',
            'shipping_method' => $shipping ?? '',
            'payment_method'  => $payment['method'],
            'card_name'       => $payment['card_name'],
            'card_number'     => $payment['card_number'],
            'exp_date'        => $payment['exp_date'],
            'cvv'             => $payment['cvv'],
            'total'           => $total,
        ]);

        // مسح الـ session بعد إتمام الطلب
        session()->forget('checkout');

        return redirect()->route('orders.index')
            ->with('success', 'Order Completed Successfully!');
    }
}
