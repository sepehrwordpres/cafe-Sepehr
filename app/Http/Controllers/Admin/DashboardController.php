<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * نمایش صفحه اصلی داشبورد ادمین و لیست سفارش‌ها
     */
    public function index()
    {
        $user = auth()->user();
        
        // دریافت سفارش‌های رستوران ادمین به همراه میز مربوطه و اقلام سفارش
        $orders = Order::where('restaurant_id', $user->restaurant_id)
            ->with(['table', 'items.product'])
            ->latest()
            ->get();

        return view('admin.dashboard', compact('orders'));
    }

    /**
     * تغییر وضعیت سفارش (مثلاً از در انتظار به آماده یا تکمیل شده)
     */
    public function updateStatus(Request $request, Order $order)
    {
        $user = auth()->user();

        // بررسی اینکه سفارش متعلق به رستوران ادمین باشد
        if ($order->restaurant_id !== $user->restaurant_id) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:pending,preparing,completed,cancelled'
        ]);

        $order->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'وضعیت سفارش با موفقیت به‌روزرسانی شد.');
    }
}