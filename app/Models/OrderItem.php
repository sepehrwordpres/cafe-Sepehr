<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = ['order_id', 'product_id', 'quantity', 'price'];

    // ارتباط با سفارش اصلی
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // ارتباط با محصول خریداری شده
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}