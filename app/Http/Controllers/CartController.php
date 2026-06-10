<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // عرض السلة
    public function index(Request $request)
    {
        $cartItems = Cart::with('product')->where('user_ip', $request->ip())->get();
        $categories = Category::where('status', 'True')->get();
        return view('cart', compact('cartItems', 'categories'));
    }

    // الإضافة للسلة
    public function store(Request $request)
    {
        $product = Product::find($request->product_id);
        if (!$product) return redirect()->back();

        $cartItem = new Cart();
        $cartItem->product_id = $product->id;
        $cartItem->price = $product->price;
        $cartItem->quantity = $request->quantity;
        $cartItem->user_ip = $request->ip();
        $cartItem->save();

        return redirect()->back();
    }

    // حذف منتج من السلة (هذا هو الكود اللي كان ناقصك)
    public function destroy($id)
    {
        $item = Cart::find($id);
        if($item) {
            $item->delete();
        }
        return redirect()->back();
    }
}