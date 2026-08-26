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
    Schema::create('table_sessions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('restaurant_id')->constrained()->cascadeOnDelete(); // اتصال به کافه
        $table->foreignId('table_id')->constrained()->cascadeOnDelete(); // اتصال به میز
        $table->string('session_id')->unique(); // شناسه سشن کاربر برای پیگیری بدون لاگین
        $table->boolean('is_active')->default(true); // آیا مشتری هنوز سر میز است؟
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_sessions');
    }
};
