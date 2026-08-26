<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Table extends Model
{
    // فیلدهای مجاز برای ثبت در دیتابیس
    protected $fillable = [
        'restaurant_id', 
        'table_number', 
        'token',       // <--- این فیلد جا افتاده بود
        'qr_code_path', 
        'is_active'
    ];

    // هر میز متعلق به یک کافه‌ست
    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }
}