<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TableSession extends Model
{
    // فیلدهای مجاز برای ثبت
    protected $fillable = ['restaurant_id', 'table_id', 'session_id', 'is_active'];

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
}