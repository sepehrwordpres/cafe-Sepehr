<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->foreignId('restaurant_id')->constrained()->cascadeOnDelete(); // اتصال به کافه
        $table->foreignId('category_id')->constrained()->cascadeOnDelete(); // اتصال به دسته‌بندی
        $table->string('name'); // نام محصول
        $table->text('description')->nullable(); // توضیحات محصول (اختیاری)
        // برای قیمت در ایران معمولا عدد صحیح بزرگ استفاده میشه تا با تومان و ریال مشکل نخوریم
        $table->unsignedBigInteger('price'); 
        $table->string('image_path')->nullable(); // مسیر عکس محصول
        $table->boolean('is_active')->default(true); // وضعیت فعال/غیرفعال
        $table->integer('sort_order')->default(0); // مرتب‌سازی در منو
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
