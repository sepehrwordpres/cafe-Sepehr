<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = ['restaurant_id', 'table_id', 'session_id'];

    // ارتباط با کافه
    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }

    // ارتباط با میز
    public function table()
    {
        return $this->belongsTo(Table::class);
    }

    // یک سبد خرید می‌تواند چندین آیتم (محصول) داشته باشد
    public function items()
    {
        return $this->hasMany(CartItem::class);
    }
}