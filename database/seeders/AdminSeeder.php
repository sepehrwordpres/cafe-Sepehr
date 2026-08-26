<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // ۱. ساخت یک کافه پیش‌فرض
        $restaurant = Restaurant::create([
            'name' => 'کافه تستی'
        ]);

        // ۲. ساخت مدیر برای این کافه
        User::create([
            'name' => 'مدیر کافه',
            'email' => 'admin@cafe.com',
            'password' => Hash::make('password'), // پسورد: password
            'restaurant_id' => $restaurant->id
        ]);
    }
}