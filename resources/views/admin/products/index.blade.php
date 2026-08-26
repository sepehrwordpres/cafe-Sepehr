کد کامل و اصلاح‌شده‌ی فایل `resources/views/admin/products/index.blade.php` با رفع خطای متد `count()`:

```html
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مدیریت محصولات - کافه آرتا</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- لود کردن Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { background-color: #FAF6ED; font-family: Tahoma, sans-serif; }
        .bg-cafe-green { background-color: #0B4619; }
        .text-cafe-green { color: #0B4619; }
        .border-cafe-gold { border-color: #C5A059; }
    </style>
</head>
<body class="min-h-screen flex flex-col" x-data="{ 
    editOpen: false, 
    product: { id: '', name: '', category_id: '', price: '', description: '', is_active: 1 },
    openEditModal(prod) {
        this.product = { ...prod };
        this.editOpen = true;
    }
}">

    <!-- هدر پنل -->
    <header class="bg-cafe-green text-white shadow px-6 py-4 flex justify-between items-center">
        <h1 class="text-xl font-bold">مدیریت محصولات منو</h1>
        <div class="flex gap-3">
            <a href="{{ route('admin.categories.index') }}" class="text-sm bg-green-800 px-3 py-1.5 rounded-lg hover:bg-green-900 transition">مدیریت دسته‌ها</a>
            <a href="{{ route('admin.dashboard') }}" class="text-sm bg-amber-600 px-3 py-1.5 rounded-lg hover:bg-amber-700 transition">داشبورد</a>
        </div>
    </header>

    <main class="flex-1 p-6 max-w-6xl mx-auto w-full">

        <!-- نمایش پیام موفقیت یا خطا -->
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg text-sm">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- فرم افزودن محصول جدید -->
        <div class="bg-white p-6 rounded-xl shadow-md border border-cafe-gold mb-6">
            <h2 class="text-lg font-semibold text-cafe-green mb-4">افزودن محصول جدید به منو</h2>
            
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-6 gap-4 items-end">
                @csrf
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">دسته‌بندی:</label>
                    <select name="category_id" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-800 bg-white">
                        <option value="">انتخاب کنید...</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">نام محصول:</label>
                    <input type="text" name="name" required placeholder="مثلاً: کافه لاته" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-800">
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">قیمت (تومان):</label>
                    <input type="number" name="price" required placeholder="مثلاً: 180000" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-800">
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">وضعیت اولیه:</label>
                    <select name="is_active" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-800 bg-white">
                        <option value="1" selected>موجود</option>
                        <option value="0">ناموجود</option>
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">تصویر محصول:</label>
                    <input type="file" name="image" accept="image/*" class="w-full text-xs text-gray-500 border rounded-lg p-1 bg-gray-50 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-xs file:bg-green-100 file:text-green-800 hover:file:bg-green-200">
                </div>

                <div>
                    <button type="submit" class="w-full bg-cafe-green text-white px-6 py-2 rounded-lg hover:bg-green-900 transition h-[42px] font-bold">
                        ثبت محصول
                    </button>
                </div>
            </form>
        </div>

        <!-- بخش فیلتر محصولات (به سبک داشبورد) -->
        <div class="bg-white p-4 rounded-xl shadow-md border border-cafe-gold mb-6 flex flex-col md:flex-row justify-between items-center gap-4">
            <form action="{{ route('admin.products.index') }}" method="GET" class="flex flex-wrap md:flex-nowrap gap-3 items-end w-full md:w-auto">
                <div class="w-full md:w-64">
                    <label class="block text-gray-700 text-xs font-bold mb-1">فیلتر بر اساس دسته‌بندی:</label>
                    <select name="category_id" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-800 text-sm bg-white">
                        <option value="">همه دسته‌بندی‌ها</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="flex gap-2">
                    <button type="submit" class="bg-cafe-green text-white px-5 py-2 rounded-lg text-sm hover:bg-green-900 transition font-semibold h-[38px]">
                        اعمال فیلتر
                    </button>
                    @if(request('category_id'))
                        <a href="{{ route('admin.products.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm hover:bg-gray-300 transition flex items-center h-[38px]">
                            حذف فیلتر
                        </a>
                    @endif
                </div>
            </form>
            
            <div class="text-sm text-gray-600 bg-gray-50 px-4 py-2 rounded-lg border">
                تعداد نتایج: <span class="font-bold text-cafe-green">{{ $products->count() }}</span> محصول
            </div>
        </div>

        <!-- لیست محصولات -->
        <div class="bg-white rounded-xl shadow-md border border-cafe-gold overflow-hidden">
            <table class="w-full text-right border-collapse">
                <thead>
                    <tr class="bg-cafe-green text-white text-sm">
                        <th class="p-3">ردیف</th>
                        <th class="p-3">تصویر</th>
                        <th class="p-3">نام محصول</th>
                        <th class="p-3">دسته‌بندی</th>
                        <th class="p-3">قیمت (تومان)</th>
                        <th class="p-3 text-center">وضعیت</th>
                        <th class="p-3 text-center">عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $index => $product)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3">{{ $index + 1 }}</td>
                            <td class="p-3">
                                @if($product->image_path)
                                    <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="w-10 h-10 object-cover rounded-lg border">
                                @else
                                    <span class="text-xs text-gray-400">بدون عکس</span>
                                @endif
                            </td>
                            <td class="p-3 font-medium text-gray-800">{{ $product->name }}</td>
                            <td class="p-3 text-gray-600">{{ $product->category->name ?? '-' }}</td>
                            <td class="p-3 font-semibold text-amber-700">{{ number_format($product->price) }}</td>
                            
                            <!-- دکمه مدیریت وضعیت موجودی -->
                            <td class="p-3 text-center">
                                <form action="{{ route('admin.products.toggle-status', $product->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-3 py-1 rounded-full text-xs font-bold transition {{ $product->is_active ? 'bg-green-100 text-green-800 hover:bg-green-200' : 'bg-red-100 text-red-800 hover:bg-red-200' }}">
                                        {{ $product->is_active ? 'موجود' : 'ناموجود' }}
                                    </button>
                                </form>
                            </td>

                            <td class="p-3 text-center flex justify-center items-center gap-2">
                                <!-- دکمه ویرایش (بازکننده مودال Alpine.js) -->
                                <button @click="openEditModal({{ json_encode($product) }})" class="bg-amber-600 text-white px-3 py-1 rounded-lg text-xs hover:bg-amber-700 transition font-semibold">
                                    ویرایش
                                </button>

                                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('آیا از حذف این محصول مطمئن هستید؟');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-semibold">حذف</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-6 text-center text-gray-500">هنوز هیچ محصولی ثبت نشده است.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </main>

    <!-- مودال (پاپ‌آپ) ویرایش محصول با Alpine.js -->
    <div x-show="editOpen" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 p-4">
        <div @click.away="editOpen = false" class="bg-white rounded-xl shadow-xl max-w-lg w-full p-6 border border-cafe-gold">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-cafe-green">ویرایش محصول</h3>
                <button @click="editOpen = false" class="text-gray-400 hover:text-gray-600 font-bold text-xl">&times;</button>
            </div>

            <!-- فرم ویرایش -->
            <form :action="'/admin/products/' + product.id" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-1">نام محصول:</label>
                    <input type="text" name="name" x-model="product.name" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-800 text-sm">
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-1">دسته‌بندی:</label>
                    <select name="category_id" x-model="product.category_id" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-800 text-sm bg-white">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-1">قیمت (تومان):</label>
                    <input type="number" name="price" x-model="product.price" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-800 text-sm">
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-1">وضعیت موجودی:</label>
                    <select name="is_active" x-model="product.is_active" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-800 text-sm bg-white">
                        <option value="1">موجود</option>
                        <option value="0">ناموجود</option>
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-1">توضیحات:</label>
                    <textarea name="description" x-model="product.description" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-800 text-sm"></textarea>
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-1">تصویر جدید (اختیاری):</label>
                    <input type="file" name="image" accept="image/*" class="w-full text-xs text-gray-500 border rounded-lg p-1 bg-gray-50">
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="editOpen = false" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-lg text-sm hover:bg-gray-400 transition font-semibold">انصراف</button>
                    <button type="submit" class="bg-cafe-green text-white px-6 py-2 rounded-lg text-sm hover:bg-green-900 transition font-bold">ذخیره تغییرات</button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>

```