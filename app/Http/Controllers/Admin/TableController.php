<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Table;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TableController extends Controller
{
    /**
     * نمایش لیست میزها و فرم افزودن میز جدید
     */
    public function index()
    {
        $restaurantId = auth()->user()->restaurant_id;

        $tables = Table::where('restaurant_id', $restaurantId)
            ->orderBy('table_number')
            ->get();

        return view('admin.tables.index', compact('tables'));
    }

    /**
     * ذخیره میز جدید و ساخت توکن اختصاصی (UUID) برای QR Code
     */
    public function store(Request $request)
    {
        $request->validate([
            'table_number' => 'required|integer|min:1',
        ], [
            'table_number.required' => 'وارد کردن شماره میز الزامی است.',
        ]);

        $restaurantId = auth()->user()->restaurant_id;

        // بررسی اینکه این شماره میز تکراری نباشد
        $exists = Table::where('restaurant_id', $restaurantId)
            ->where('table_number', $request->table_number)
            ->exists();

        if ($exists) {
            return back()->withErrors(['table_number' => 'این شماره میز قبلاً ثبت شده است.']);
        }

        Table::create([
            'restaurant_id' => $restaurantId,
            'table_number' => $request->table_number,
            'token' => Str::uuid(), // توکن منحصربه‌فرد برای اسکن منوی میز
            'is_active' => true,
        ]);

        return redirect()->route('admin.tables.index')->with('success', 'میز جدید با موفقیت اضافه شد.');
    }
/**
     * دانلود تصویر QR Code میز
     */
    public function downloadQr(Table $table)
    {
        if ($table->restaurant_id !== auth()->user()->restaurant_id) {
            abort(403);
        }

        $menuUrl = url('/menu/' . $table->token);
        // دریافت تصویر باکیفیت‌تر برای چاپ (مثلا 300x300)
        $qrCodeUrl = "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=" . urlencode($menuUrl);
        
        $imageContent = @file_get_contents($qrCodeUrl);

        if (!$imageContent) {
            return back()->withErrors(['qr' => 'خطا در دریافت تصویر QR Code. لطفا دوباره تلاش کنید.']);
        }

        $fileName = 'table-' . $table->table_number . '-qr.png';

        return response($imageContent)
            ->header('Content-Type', 'image/png')
            ->header('Content-Disposition', 'attachment; filename="' . $fileName . '"');
    }
    /**
     * حذف میز
     */
    public function destroy(Table $table)
    {
        if ($table->restaurant_id !== auth()->user()->restaurant_id) {
            abort(403);
        }

        $table->delete();

        return redirect()->route('admin.tables.index')->with('success', 'میز با موفقیت حذف شد.');
    }
}