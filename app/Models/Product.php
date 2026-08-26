<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // فیلدهای مجاز برای ثبت در دیتابیس
   protected $fillable = [
    'restaurant_id', 
    'category_id', 
    'name', 
    'description', 
    'price', 
    'image_path', 
    'is_active', // نام درست مطابق با دیتابیس
    'sort_order',
];

    // هر محصول متعلق به یک کافه‌ست
    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }

    // هر محصول متعلق به یک دسته‌بندی است
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}