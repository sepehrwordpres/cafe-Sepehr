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
    Schema::table('users', function (Blueprint $table) {
        // اضافه کردن کلید خارجی برای اتصال هر مدیر به کافه خودش
        // nullable است چون شاید بعدا مدیر کل (Super Admin) داشته باشیم
        $table->foreignId('restaurant_id')->nullable()->constrained()->cascadeOnDelete();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
