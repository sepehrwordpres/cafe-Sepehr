<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// اضافه کردن restaurant_id به لیست فیلدهای مجاز
#[Fillable(['name', 'email', 'password', 'restaurant_id'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * هر کاربر (مدیر) متعلق به یک کافه است
     * با این تابع می‌تونیم به کافه‌ی این مدیر دسترسی داشته باشیم
     */
    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }
}