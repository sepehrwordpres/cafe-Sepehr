<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    // فیلدهای مجاز برای ثبت در دیتابیس
    protected $fillable = ['restaurant_id', 
    'category_id', 
    'name', 
    'description', 
    'price', 
    'image_path', // این خط اضافه شد
    'is_active', 
    'sort_order'];

    // هر دسته‌بندی متعلق به یک کافه‌ست
    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }

    // هر دسته‌بندی می‌تونه چندین محصول داشته باشه
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}