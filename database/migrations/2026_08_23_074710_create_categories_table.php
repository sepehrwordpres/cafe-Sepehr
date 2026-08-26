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
    Schema::create('categories', function (Blueprint $table) {
        $table->id();
        // اتصال دسته‌بندی به کافه مربوطه
        $table->foreignId('restaurant_id')->constrained()->cascadeOnDelete();
        $table->string('name'); // نام دسته‌بندی (مثل: نوشیدنی گرم)
        $table->boolean('is_active')->default(true); // وضعیت فعال/غیرفعال بودن
        $table->integer('sort_order')->default(0); // برای مرتب‌سازی دلخواه در منو
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
