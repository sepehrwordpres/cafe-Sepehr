<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    protected $fillable = ['cart_id', 'product_id', 'quantity'];

    // ارتباط با سبد خرید اصلی
    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    // ارتباط با محصول انتخاب شده
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}