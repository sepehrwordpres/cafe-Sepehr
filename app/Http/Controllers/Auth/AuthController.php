<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * نمایش فرم ورود به پنل ادمین
     */
    public function showLogin()
    {
        // اگر ادمین از قبل لاگین کرده باشد، به پنل هدایت می‌شود
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.login');
    }

    /**
     * پردازش عملیات ورود (Login)
     */
    public function login(Request $request)
    {
        // اعتبارسنجی اطلاعات ورودی فرم
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'وارد کردن ایمیل الزامی است.',
            'email.email' => 'فرمت ایمیل نامعتبر است.',
            'password.required' => 'وارد کردن کلمه عبور الزامی است.',
        ]);

        // تلاش برای احراز هویت کاربر
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // هدایت به صفحه داشبورد ادمین پس از ورود موفق
            return redirect()->intended(route('admin.dashboard'));
        }

        // اگر اطلاعات اشتباه بود، بازگشت به فرم با خطای ایمیل
        return back()->withErrors([
            'email' => 'اطلاعات وارد شده با داده‌های ما مطابقت ندارد.',
        ])->onlyInput('email');
    }

    /**
     * خروج ادمین از سیستم (Logout)
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // هدایت به صفحه ورود پس از خروج
        return redirect()->route('login');
    }
}