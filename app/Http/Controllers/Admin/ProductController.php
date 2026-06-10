<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // دالة لعرض جميع المنتجات
    public function index()
    {
        // سحب كل المنتجات من قاعدة البيانات
        $products = Product::all(); 
        
        // إرسال البيانات لصفحة العرض
        return view('admin.product.index', compact('products'));
    }
    // دالة لعرض صفحة إضافة منتج جديد
    public function create()
    {
        // جلب جميع الفئات من قاعدة البيانات لعرضها في القائمة المنسدلة
        $categories = Category::all();
        return view('admin.product.create', compact('categories'));
    }

    // دالة لاستقبال بيانات المنتج وحفظها
    public function store(Request $request)
    {
        $data = new Product();
        $data->category_id = $request->category_id; // ربط المنتج بالفئة المختارة
        $data->title = $request->title;
        $data->keywords = $request->keywords;
        $data->description = $request->description;
        $data->price = $request->price;
        $data->quantity = $request->quantity;
        $data->status = $request->status;
        // كود معالجة ورفع الصورة
        if($request->hasFile('image')) {
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension(); // الحصول على امتداد الصورة
            $filename = time() . '.' . $extension; // توليد اسم فريد للصورة باستخدام الوقت
            $file->move('uploads/products/', $filename); // حفظ الصورة في مجلد public
            $data->image = $filename; // حفظ اسم الصورة في قاعدة البيانات
        }
        $data->save();

        return redirect('/admin/product/create');
    }
    // دالة لحذف المنتج
    public function destroy($id)
    {
        // البحث عن المنتج حسب الـ ID
        $data = Product::find($id); 
        
        // حذف المنتج من قاعدة البيانات
        $data->delete(); 
        
        // إعادة تحديث الصفحة
        return redirect()->back(); 
    }
    // دالة لعرض صفحة التعديل مع بيانات المنتج القديمة
    public function edit($id)
    {
        $product = Product::find($id); // جلب بيانات المنتج المراد تعديله
        $categories = Category::all(); // جلب الفئات عشان لو بده يغير الفئة
        return view('admin.product.edit', compact('product', 'categories'));
    }

    // دالة لاستقبال البيانات المعدلة وحفظها
    public function update(Request $request, $id)
    {
        $data = Product::find($id);
        $data->category_id = $request->category_id;
        $data->title = $request->title;
        $data->price = $request->price;
        $data->quantity = $request->quantity;
        $data->keywords = $request->keywords;
        $data->description = $request->description;
        $data->status = $request->status;

        // إذا رفع صورة جديدة، بنعدلها. إذا ما رفع، بضل محتفظ بالصورة القديمة
        if($request->hasFile('image')) {
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();
            $filename = time() . '.' . $extension;
            $file->move('uploads/products/', $filename);
            $data->image = $filename;
        }

        $data->save(); // حفظ التعديلات
        return redirect('/admin/product'); // الرجوع للجدول
    }
}