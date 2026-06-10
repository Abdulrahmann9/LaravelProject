<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Order;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    // عرض صفحة الدفع
    public function index(Request $request)
    {
        $cartItems = Cart::with('product')->where('user_ip', $request->ip())->get();
        $categories = Category::where('status', 'True')->get();
        
        $grandTotal = 0;
        foreach($cartItems as $item) {
            $grandTotal += $item->price * $item->quantity;
        }

        // إذا السلة فاضية رجعه للرئيسية
        if($cartItems->count() == 0) return redirect('/'); 

        return view('checkout', compact('cartItems', 'categories', 'grandTotal'));
    }

    // حفظ الطلب وتفريغ السلة
    public function store(Request $request)
    {
        // 1. إنشاء الطلب
        $order = new Order();
        $order->name = $request->name;
        $order->phone = $request->phone;
        $order->address = $request->address;
        $order->total_price = $request->total_price;
        $order->save();

        // 2. تفريغ سلة هذا الزبون بعد نجاح الطلب
        Cart::where('user_ip', $request->ip())->delete();

        // 3. رسالة نجاح والرجوع للرئيسية
        echo "<script>alert('Order Placed Successfully! Thank you.'); window.location.href='/';</script>";
    }
}