<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // دالة لعرض الصفحة الرئيسية للمتجر
    public function index()
    {
        // جلب الفئات والمنتجات النشطة فقط
        $categories = Category::where('status', 'True')->get();
        $products = Product::where('status', 'True')->get();

        // إرسال البيانات لصفحة welcome الافتراضية
        return view('welcome', compact('categories', 'products'));
    }
   // دالة لعرض تفاصيل منتج واحد
    public function show($id)
    {
        // جلب المنتج المطلوب
        $product = Product::find($id); 
        
        // جلب الفئات عشان شريط التنقل (Navbar) يضل شغال بالصفحة
        $categories = Category::where('status', 'True')->get(); 
        
        return view('details', compact('product', 'categories'));
    } 
}