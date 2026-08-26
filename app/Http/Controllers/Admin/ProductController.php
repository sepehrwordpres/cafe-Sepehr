<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * نمایش لیست محصولات به همراه فرم افزودن و قابلیت فیلتر دسته‌بندی
     */
    public function index(Request $request)
    {
        $restaurantId = auth()->user()->restaurant_id;

        // دریافت دسته‌بندی‌های همین کافه برای انتخاب در فرم و فیلتر
        $categories = Category::where('restaurant_id', $restaurantId)->get();

        // کوئری پایه محصولات به همراه دسته‌بندی مربوطه
        $query = Product::where('restaurant_id', $restaurantId)
            ->with('category');

        // اعمال فیلتر بر اساس دسته‌بندی در صورت ارسال
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $products = $query->orderBy('category_id')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    /**
     * ذخیره محصول جدید
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'is_active' => 'required|in:0,1',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ], [
            'category_id.required' => 'انتخاب دسته‌بندی الزامی است.',
            'name.required' => 'وارد کردن نام محصول الزامی است.',
            'price.required' => 'وارد کردن قیمت محصول الزامی است.',
            'is_active.required' => 'تعیین وضعیت موجودی الزامی است.',
            'image.image' => 'فایل انتخاب شده باید یک تصویر باشد.',
            'image.mimes' => 'فرمت تصویر باید یکی از فرمت‌های jpeg, png, jpg, webp باشد.',
            'image.max' => 'حجم عکس نباید بیشتر از 5 مگابایت باشد.',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        Product::create([
            'restaurant_id' => auth()->user()->restaurant_id,
            'category_id' => $request->category_id,
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
            'image_path' => $imagePath,
            'is_active' => $request->is_active,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'محصول جدید با موفقیت اضافه شد.');
    }

    /**
     * حذف محصول
     */
    public function destroy(Product $product)
    {
        if ($product->restaurant_id !== auth()->user()->restaurant_id) {
            abort(403);
        }

        if ($product->image_path && Storage::disk('public')->exists($product->image_path)) {
            Storage::disk('public')->delete($product->image_path);
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'محصول با موفقیت حذف شد.');
    }

    /**
     * تغییر سریع وضعیت موجودی محصول
     */
    public function toggleStatus(Product $product)
    {
        $product->update([
            'is_active' => !$product->is_active
        ]);

        return back()->with('success', 'وضعیت موجودی محصول به‌روزرسانی شد.');
    }

    /**
     * نمایش فرم ویرایش محصول
     */
    public function edit(Product $product)
    {
        $restaurantId = auth()->user()->restaurant_id;

        if ($product->restaurant_id !== $restaurantId) {
            abort(403);
        }

        $categories = Category::where('restaurant_id', $restaurantId)->get();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * به‌روزرسانی اطلاعات محصول
     */
    public function update(Request $request, Product $product)
    {
        if ($product->restaurant_id !== auth()->user()->restaurant_id) {
            abort(403);
        }

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'is_active' => 'required|in:0,1',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ], [
            'category_id.required' => 'انتخاب دسته‌بندی الزامی است.',
            'name.required' => 'وارد کردن نام محصول الزامی است.',
            'price.required' => 'وارد کردن قیمت محصول الزامی است.',
            'is_active.required' => 'تعیین وضعیت موجودی الزامی است.',
            'image.image' => 'فایل انتخاب شده باید یک تصویر باشد.',
            'image.mimes' => 'فرمت تصویر باید یکی از فرمت‌های jpeg, png, jpg, webp باشد.',
            'image.max' => 'حجم عکس نباید بیشتر از 5 مگابایت باشد.',
        ]);

        $imagePath = $product->image_path;

        if ($request->hasFile('image')) {
            if ($imagePath && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $product->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
            'image_path' => $imagePath,
            'is_active' => $request->is_active,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'محصول با موفقیت ویرایش شد.');
    }
}