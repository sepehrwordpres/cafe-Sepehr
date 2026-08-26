<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['restaurant_id', 'table_id', 'session_id', 'total_amount', 'status'];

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

    // یک سفارش می‌تواند چندین آیتم (محصول) داشته باشد
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}