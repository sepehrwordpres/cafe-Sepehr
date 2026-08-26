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
    Schema::create('restaurants', function (Blueprint $table) {
        $table->id(); // شناسه یکتا برای هر کافه
        $table->string('name'); // نام کافه
        $table->timestamps(); // زمان ایجاد و آپدیت
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('restaurants');
    }
};
