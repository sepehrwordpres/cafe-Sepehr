<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\TableController;
use App\Http\Controllers\Customer\MenuController;

// مسیر صفحه اصلی (هدایت به صفحه لاگین)
Route::get('/', function () {
    return redirect()->route('login');
});

// مسیرهای منوی مشتری و ثبت سفارش
Route::get('/menu/{token}', [MenuController::class, 'show'])->name('customer.menu');
Route::get('/qr/{token}', [MenuController::class, 'show']);
Route::post('/order/submit', [MenuController::class, 'storeOrder'])->name('customer.order.submit');

// مسیرهای احراز هویت ادمین (Guest یعنی فقط کاربران مهمان می‌توانند ببینند)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

// مسیر خروج از سیستم
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// مسیرهای پنل مدیریت (مخصوص ادمین‌های لاگین کرده)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // مدیریت دسته‌بندی‌ها و محصولات (فعال‌سازی ویرایش و به‌روزرسانی برای هر دو)
    Route::resource('categories', CategoryController::class)->except(['show']); 
    Route::resource('products', ProductController::class)->except(['show']); 
    Route::resource('tables', TableController::class)->except(['show', 'edit', 'update']);
    
    // روت تغییر وضعیت موجودی محصول
    Route::patch('/products/{product}/toggle-status', [ProductController::class, 'toggleStatus'])->name('products.toggle-status');

    // روت تغییر وضعیت سفارش‌های میز
    Route::post('/orders/{order}/status', [DashboardController::class, 'updateStatus'])->name('orders.status');
    
    // روت دانلود QR Code میز
    Route::get('/tables/{table}/download-qr', [TableController::class, 'downloadQr'])->name('tables.downloadQr');
});