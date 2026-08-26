<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Restaurant extends Model
{
    // فیلدهایی که اجازه داریم از طریق فرم‌ها و کد پر کنیم
    protected $fillable = ['name'];

    // یک کافه می‌تونه چند کاربر (مدیر) داشته باشه
    public function users()
    {
        return $this->hasMany(User::class);
    }

    // یک کافه می‌تونه چندین دسته‌بندی منو داشته باشه
    public function categories()
    {
        return $this->hasMany(Category::class);
    }

    // یک کافه می‌تونه چندین محصول داشته باشه
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    // یک کافه می‌تونه چندین میز داشته باشه
    public function tables()
    {
        return $this->hasMany(Table::class);
    }
}