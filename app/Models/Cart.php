<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    // علاقة تربط السلة بالمنتج
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
