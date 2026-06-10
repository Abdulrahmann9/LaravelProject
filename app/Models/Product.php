<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // علاقة تربط المنتج بالفئة الخاصة به
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
