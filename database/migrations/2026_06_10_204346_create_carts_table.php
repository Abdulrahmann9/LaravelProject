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
    Schema::create('carts', function (Blueprint $table) {
        $table->id();
        // ربط السلة بالمنتج
        $table->foreignId('product_id')->constrained('products')->onDelete('cascade'); 
        $table->string('user_ip')->nullable(); // تمييز الزبون
        $table->integer('quantity')->default(1); // الكمية
        $table->decimal('price', 10, 2); // السعر وقت الإضافة
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};
