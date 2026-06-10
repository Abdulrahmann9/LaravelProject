<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
   
    public function index()
    {
        // سحب كل البيانات من جدول الفئات
        $categories = Category::all(); 
        
        // إرسال البيانات لصفحة العرض
        return view('admin.category.index', compact('categories'));
    }

    // دالة لعرض صفحة إضافة فئة جديدة
    public function create()
    {
        return view('admin.category.create');
    }

    // دالة لاستقبال البيانات من الفورم وحفظها بقاعدة البيانات
    public function store(Request $request)
    {
        $data = new Category();
        $data->parent_id = 0; 
        $data->title = $request->title;
        $data->keywords = $request->keywords;
        $data->description = $request->description;
        $data->status = $request->status;
        $data->save();

        return redirect('admin/category/create'); // بعد الحفظ يرجع لنفس الصفحة
    }
}