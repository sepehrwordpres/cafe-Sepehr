<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مدیریت میزها و QR Code - کافه آرتا</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #FAF6ED; font-family: Tahoma, sans-serif; }
        .bg-cafe-green { background-color: #0B4619; }
        .text-cafe-green { color: #0B4619; }
        .border-cafe-gold { border-color: #C5A059; }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <!-- هدر پنل -->
    <header class="bg-cafe-green text-white shadow px-6 py-4 flex justify-between items-center">
        <h1 class="text-xl font-bold">مدیریت میزها و کدهای QR</h1>
        <div class="flex gap-3">
            <a href="{{ route('admin.products.index') }}" class="text-sm bg-green-800 px-3 py-1.5 rounded-lg hover:bg-green-900 transition">مدیریت محصولات</a>
            <a href="{{ route('admin.dashboard') }}" class="text-sm bg-amber-600 px-3 py-1.5 rounded-lg hover:bg-amber-700 transition">داشبورد</a>
        </div>
    </header>

    <main class="flex-1 p-6 max-w-5xl mx-auto w-full">

        <!-- پیام موفقیت یا خطا -->
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg text-sm">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- فرم افزودن میز جدید -->
        <div class="bg-white p-6 rounded-xl shadow-md border border-cafe-gold mb-6">
            <h2 class="text-lg font-semibold text-cafe-green mb-4">افزودن میز جدید</h2>
            
            <form action="{{ route('admin.tables.store') }}" method="POST" class="flex gap-4 items-end">
                @csrf
                <div class="flex-1">
                    <label class="block text-gray-700 text-sm font-bold mb-2">شماره میز:</label>
                    <input type="number" name="table_number" required placeholder="مثلاً: 1" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-800">
                </div>
                <button type="submit" class="bg-cafe-green text-white px-8 py-2 rounded-lg hover:bg-green-900 transition h-[42px] font-bold">
                    ثبت و ساخت میز
                </button>
            </form>
        </div>

        <!-- لیست میزها و کدهای QR -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($tables as $table)
                <div class="bg-white p-5 rounded-xl shadow-md border border-cafe-gold flex flex-col items-center text-center">
                    <h3 class="text-xl font-bold text-cafe-green mb-3">میز شماره {{ $table->table_number }}</h3>
                    
                    @php
                        // لینک اختصاصی مشتری برای این میز
                        $menuUrl = url('/menu/' . $table->token);
                        // لینک تولید آنلاین QR Code با استفاده از سرویس QR Server
                        $qrCodeUrl = "https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=" . urlencode($menuUrl);
                    @endphp

                    <!-- نمایش تصویر QR Code -->
                    <div class="bg-gray-50 p-3 rounded-lg border mb-3">
                        <img src="{{ $qrCodeUrl }}" alt="QR Code میز {{ $table->table_number }}" class="w-36 h-36 mx-auto">
                    </div>

                    <p class="text-xs text-gray-500 mb-4 break-all" dir="ltr">{{ $menuUrl }}</p>

                    <!-- دکمه‌های عملیاتی میز -->
                    <div class="flex gap-2 w-full mb-2">
                        <!-- دکمه دانلود QR Code باکیفیت برای چاپ -->
                        <a href="{{ route('admin.tables.downloadQr', $table->id) }}" class="flex-1 bg-green-700 text-white text-xs py-2 rounded-lg hover:bg-green-800 transition text-center font-bold flex items-center justify-center gap-1">
                            📥 دانلود QR
                        </a>
                        <a href="{{ $menuUrl }}" target="_blank" class="flex-1 bg-amber-600 text-white text-xs py-2 rounded-lg hover:bg-amber-700 transition text-center font-bold flex items-center justify-center">
                            مشاهده منو
                        </a>
                    </div>

                    <div class="w-full">
                        <form action="{{ route('admin.tables.destroy', $table->id) }}" method="POST" onsubmit="return confirm('آیا از حذف این میز مطمئن هستید؟');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full bg-red-600 text-white text-xs py-1.5 rounded-lg hover:bg-red-700 transition font-bold">
                                حذف میز
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-3 bg-white p-6 rounded-xl shadow-md border border-cafe-gold text-center text-gray-500">
                     هنوز هیچ میزی ثبت نشده است.
                </div>
            @endforelse
        </div>

    </main>

</body>
</html>