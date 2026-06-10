<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        // ربط المنتج بالفئة (إذا حذفت الفئة تحذف منتجاتها تلقائياً)
        $table->foreignId('category_id')->constrained('categories')->onDelete('cascade'); 
        $table->string('title');
        $table->string('keywords')->nullable();
        $table->text('description')->nullable();
        $table->decimal('price', 10, 2); // السعر
        $table->integer('quantity')->default(0); // الكمية المتوفرة
        $table->string('image')->nullable(); // صورة المنتج
        $table->string('status', 5)->default('True');
        $table->timestamps();
    });
}
};
