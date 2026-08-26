<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    /**
     * نمایش لیست دسته‌بندی‌های کافه مدیریت مربوطه
     */
    public function index()
    {
        // دریافت کافه کاربر لاگین کرده
        $restaurantId = auth()->user()->restaurant_id;
        
        // گرفتن دسته‌بندی‌های مربوط به این کافه بر اساس ترتیب
        $categories = Category::where('restaurant_id', $restaurantId)
            ->orderBy('sort_order')
            ->get();

        return view('admin.categories.index', compact('categories'));
    }

    /**
     * ذخیره دسته‌بندی جدید در دیتابیس
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'sort_order' => 'nullable|integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ], [
            'name.required' => 'وارد کردن نام دسته‌بندی الزامی است.',
            'image.image' => 'فایل انتخاب شده باید یک تصویر معتبر باشد.',
            'image.mimes' => 'فرمت تصویر باید یکی از فرمت‌های jpeg, png, jpg, webp باشد.',
            'image.max' => 'حجم عکس نباید بیشتر از 5 مگابایت باشد.',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('categories', 'public');
        }

        Category::create([
            'restaurant_id' => auth()->user()->restaurant_id,
            'name' => $request->name,
            'image_path' => $imagePath,
            'sort_order' => $request->sort_order ?? 0,
            'is_active' => true,
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'دسته‌بندی جدید با موفقیت اضافه شد.');
    }

    /**
     * نمایش فرم یا ارسال اطلاعات دسته‌بندی برای ویرایش
     */
    public function edit(Category $category)
    {
        // بررسی امنیت: مطمئن شویم دسته‌بندی متعلق به کافه همین ادمین است
        if ($category->restaurant_id !== auth()->user()->restaurant_id) {
            abort(403);
        }

        return response()->json($category);
    }

    /**
     * به‌روزرسانی دسته‌بندی در دیتابیس
     */
    public function update(Request $request, Category $category)
    {
        // بررسی امنیت: مطمئن شویم دسته‌بندی متعلق به کافه همین ادمین است
        if ($category->restaurant_id !== auth()->user()->restaurant_id) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'sort_order' => 'nullable|integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ], [
            'name.required' => 'وارد کردن نام دسته‌بندی الزامی است.',
            'image.image' => 'فایل انتخاب شده باید یک تصویر معتبر باشد.',
            'image.mimes' => 'فرمت تصویر باید یکی از فرمت‌های jpeg, png, jpg, webp باشد.',
            'image.max' => 'حجم عکس نباید بیشتر از 5 مگابایت باشد.',
        ]);

        $data = [
            'name' => $request->name,
            'sort_order' => $request->sort_order ?? 0,
        ];

        // اگر تصویر جدیدی آپلود شده بود
        if ($request->hasFile('image')) {
            // حذف تصویر قبلی در صورت وجود
            if ($category->image_path && Storage::disk('public')->exists($category->image_path)) {
                Storage::disk('public')->delete($category->image_path);
            }
            $data['image_path'] = $request->file('image')->store('categories', 'public');
        }

        $category->update($data);

        return redirect()->route('admin.categories.index')->with('success', 'دسته‌بندی با موفقیت ویرایش شد.');
    }

    /**
     * حذف دسته‌بندی
     */
    public function destroy(Category $category)
    {
        // بررسی امنیت: مطمئن شویم دسته‌بندی متعلق به کافه همین ادمین است
        if ($category->restaurant_id !== auth()->user()->restaurant_id) {
            abort(403);
        }

        // حذف تصویر در صورت وجود
        if ($category->image_path && Storage::disk('public')->exists($category->image_path)) {
            Storage::disk('public')->delete($category->image_path);
        }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'دسته‌بندی با موفقیت حذف شد.');
    }
}