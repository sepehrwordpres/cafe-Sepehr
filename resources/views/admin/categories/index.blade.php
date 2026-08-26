<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مدیریت دسته‌بندی‌ها - کافه آرتا</title>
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
    category: { id: '', name: '', sort_order: 0 },
    openEditModal(cat) {
        this.category = { ...cat };
        this.editOpen = true;
    }
}">

    <!-- هدر پنل -->
    <header class="bg-cafe-green text-white shadow px-6 py-4 flex justify-between items-center">
        <h1 class="text-xl font-bold">مدیریت دسته‌بندی‌های منو</h1>
        <a href="{{ route('admin.dashboard') }}" class="text-sm bg-amber-600 px-3 py-1.5 rounded-lg hover:bg-amber-700 transition">بازگشت به داشبورد</a>
    </header>

    <main class="flex-1 p-6 max-w-4xl mx-auto w-full">

        <!-- نمایش پیام موفقیت -->
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <!-- نمایش خطاهای اعتبارسنچی -->
        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- فرم افزودن دسته‌بندی جدید -->
        <div class="bg-white p-6 rounded-xl shadow-md border border-cafe-gold mb-6">
            <h2 class="text-lg font-semibold text-cafe-green mb-4">افزودن دسته‌بندی جدید</h2>
            
            <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 sm:space-y-0 sm:flex sm:gap-4 sm:items-end">
                @csrf
                <div class="flex-1">
                    <label class="block text-gray-700 text-sm font-bold mb-2">نام دسته‌بندی (مثلاً: اسپرسو بار):</label>
                    <input type="text" name="name" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-800">
                </div>
                <div class="w-full sm:w-32 mt-3 sm:mt-0">
                    <label class="block text-gray-700 text-sm font-bold mb-2">ترتیب نمایش:</label>
                    <input type="number" name="sort_order" value="0" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-800">
                </div>
                <div class="w-full sm:w-48 mt-3 sm:mt-0">
                    <label class="block text-gray-700 text-sm font-bold mb-2">تصویر دسته‌بندی:</label>
                    <input type="file" name="image" class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-green-50 file:text-cafe-green hover:file:bg-green-100">
                </div>
                <button type="submit" class="w-full sm:w-auto mt-4 sm:mt-0 bg-cafe-green text-white px-6 py-2 rounded-lg hover:bg-green-900 transition h-[42px]">
                    افزودن
                </button>
            </form>
        </div>

        <!-- لیست دسته‌بندی‌ها -->
        <div class="bg-white rounded-xl shadow-md border border-cafe-gold overflow-hidden">
            <table class="w-full text-right border-collapse">
                <thead>
                    <tr class="bg-cafe-green text-white text-sm">
                        <th class="p-3">ردیف</th>
                        <th class="p-3">تصویر</th>
                        <th class="p-3">نام دسته‌بندی</th>
                        <th class="p-3">ترتیب نمایش</th>
                        <th class="p-3 text-center">عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $index => $category)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3">{{ $index + 1 }}</td>
                            <td class="p-3">
                                @if($category->image_path)
                                    <img src="{{ asset('storage/' . $category->image_path) }}" alt="{{ $category->name }}" class="w-12 h-12 rounded-lg object-cover border border-cafe-gold">
                                @else
                                    <span class="text-xs text-gray-400">بدون عکس</span>
                                @endif
                            </td>
                            <td class="p-3 font-medium text-gray-800">{{ $category->name }}</td>
                            <td class="p-3">{{ $category->sort_order }}</td>
                            <td class="p-3 text-center flex justify-center items-center gap-2">
                                <!-- دکمه ویرایش (بازکننده مودال Alpine.js) -->
                                <button @click="openEditModal({{ json_encode($category) }})" class="bg-amber-600 text-white px-3 py-1 rounded-lg text-xs hover:bg-amber-700 transition font-semibold">
                                    ویرایش
                                </button>

                                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('آیا از حذف این دسته‌بندی مطمئن هستید؟');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-semibold">حذف</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-6 text-center text-gray-500">هنوز هیچ دسته‌بندی‌ای ثبت نشده است.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </main>

    <!-- مودال (پاپ‌آپ) ویرایش دسته‌بندی با Alpine.js -->
    <div x-show="editOpen" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 p-4">
        <div @click.away="editOpen = false" class="bg-white rounded-xl shadow-xl max-w-md w-full p-6 border border-cafe-gold">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-cafe-green">ویرایش دسته‌بندی</h3>
                <button @click="editOpen = false" class="text-gray-400 hover:text-gray-600 font-bold text-xl">&times;</button>
            </div>

            <!-- فرم ویرایش -->
            <form :action="'/admin/categories/' + category.id" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-1">نام دسته‌بندی:</label>
                    <input type="text" name="name" x-model="category.name" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-800 text-sm">
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-1">ترتیب نمایش:</label>
                    <input type="number" name="sort_order" x-model="category.sort_order" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-800 text-sm">
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-1">تصویر جدید (اختیاری):</label>
                    <input type="file" name="image" class="w-full text-xs text-gray-500 border rounded-lg p-1 bg-gray-50">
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