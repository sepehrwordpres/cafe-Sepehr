<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>داشبورد مدیریت کافه</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { 
            background-color: #f1f5f9; 
            font-family: -apple-system, BlinkMacSystemFont, "SF Pro Text", "SF Pro Icons", "Helvetica Neue", Helvetica, Arial, sans-serif;
            color: #0f172a;
        }
        /* استایل باکس‌بندی محکم و لوکس */
        .box-card {
            background: #ffffff;
            border: 2px solid #e2e8f0;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            border-radius: 1.25rem;
        }
        .box-card-inner {
            background: #f8fafc;
            border: 2px solid #cbd5e1;
            border-radius: 1rem;
        }
        .box-btn {
            background: #ffffff;
            border: 2px solid #cbd5e1;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
            transition: all 0.2s ease;
        }
        .box-btn:hover {
            border-color: #059669;
            background: #f0fdf4;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col selection:bg-emerald-500 selection:text-white">

    <!-- هدر باکس‌بندی شده -->
    <header class="box-card sticky top-4 z-30 mx-4 sm:mx-8 my-4 px-6 py-4">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row justify-between items-center gap-4">
            
            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-emerald-600 text-white flex items-center justify-center font-bold shadow-sm text-lg border-2 border-emerald-700">
                    ☕
                </div>
                <div>
                    <h1 class="text-base font-bold text-gray-900">پنل مدیریت کافه</h1>
                    <p class="text-xs text-gray-500 font-medium">مدیر محترم: {{ auth()->user()->name }}</p>
                </div>
            </div>

            <nav class="flex items-center gap-2 overflow-x-auto pb-1 sm:pb-0">
                <a href="{{ route('admin.dashboard') }}" class="bg-emerald-600 text-white px-4 py-2 rounded-xl text-xs font-bold shadow-sm border-2 border-emerald-700">
                    سفارش‌ها
                </a>
                <a href="{{ route('admin.products.index') }}" class="box-btn px-4 py-2 text-gray-700 rounded-xl text-xs font-bold">
                    محصولات
                </a>
                <a href="{{ route('admin.categories.index') }}" class="box-btn px-4 py-2 text-gray-700 rounded-xl text-xs font-bold">
                    دسته‌بندی‌ها
                </a>
                <a href="{{ route('admin.tables.index') }}" class="box-btn px-4 py-2 text-gray-700 rounded-xl text-xs font-bold">
                    میزها و QR Code
                </a>
            </nav>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="bg-red-50 hover:bg-red-100 text-red-600 border-2 border-red-200 px-4 py-2 rounded-xl text-xs font-bold transition">
                    خروج
                </button>
            </form>
        </div>
    </header>

    <!-- محتوای اصلی -->
    <main class="flex-1 p-4 sm:px-8 max-w-7xl mx-auto w-full space-y-6">
        
        @if(session('success'))
            <div class="box-card bg-emerald-50 border-emerald-300 text-emerald-900 px-5 py-3.5 rounded-2xl text-xs sm:text-sm flex items-center gap-3 font-bold">
                <span class="text-base">✨</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- کارت‌های آماری باکس‌دار -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div class="box-card p-5 flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 font-bold">کل سفارش‌ها</p>
                    <h3 class="text-2xl font-black text-gray-900 mt-1">{{ isset($orders) ? $orders->count() : 0 }}</h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-blue-50 border-2 border-blue-200 text-blue-600 flex items-center justify-center font-bold text-lg">🛒</div>
            </div>

            <div class="box-card p-5 flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 font-bold">در انتظار بررسی</p>
                    <h3 class="text-2xl font-black text-amber-600 mt-1">
                        {{ isset($orders) ? $orders->where('status', 'pending')->count() : 0 }}
                    </h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-amber-50 border-2 border-amber-200 text-amber-600 flex items-center justify-center font-bold text-lg">⏳</div>
            </div>

            <div class="box-card p-5 flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 font-bold">تکمیل شده</p>
                    <h3 class="text-2xl font-black text-emerald-600 mt-1">
                        {{ isset($orders) ? $orders->where('status', 'completed')->count() : 0 }}
                    </h3>
                </div>
                <div class="w-12 h-12 rounded-xl bg-emerald-50 border-2 border-emerald-200 text-emerald-600 flex items-center justify-center font-bold text-lg">✅</div>
            </div>
        </div>

        <!-- بخش اصلی مدیریت سفارش‌ها -->
        <div class="box-card p-6 space-y-6" x-data="{ tab: 'all' }">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 pb-4 border-b-2 border-gray-200">
                <h2 class="text-base font-black text-gray-900">مدیریت سفارش‌های لحظه‌ای میزها</h2>
                
                <!-- تب‌های فیلتر باکس‌دار -->
                <div class="flex items-center gap-1.5 bg-gray-100 border-2 border-gray-200 p-1.5 rounded-2xl text-xs font-bold overflow-x-auto w-full sm:w-auto">
                    <button @click="tab = 'all'" :class="tab === 'all' ? 'bg-white text-gray-900 shadow-sm border-2 border-gray-300' : 'text-gray-600 hover:text-gray-900 border-2 border-transparent'" class="px-3.5 py-1.5 rounded-xl transition whitespace-nowrap">
                        همه ({{ isset($orders) ? $orders->count() : 0 }})
                    </button>
                    <button @click="tab = 'pending'" :class="tab === 'pending' ? 'bg-white text-amber-700 shadow-sm border-2 border-amber-300' : 'text-gray-600 hover:text-gray-900 border-2 border-transparent'" class="px-3.5 py-1.5 rounded-xl transition whitespace-nowrap">
                        در انتظار ({{ isset($orders) ? $orders->where('status', 'pending')->count() : 0 }})
                    </button>
                    <button @click="tab = 'preparing'" :class="tab === 'preparing' ? 'bg-white text-blue-700 shadow-sm border-2 border-blue-300' : 'text-gray-600 hover:text-gray-900 border-2 border-transparent'" class="px-3.5 py-1.5 rounded-xl transition whitespace-nowrap">
                        آماده‌سازی ({{ isset($orders) ? $orders->where('status', 'preparing')->count() : 0 }})
                    </button>
                    <button @click="tab = 'completed'" :class="tab === 'completed' ? 'bg-white text-emerald-700 shadow-sm border-2 border-emerald-300' : 'text-gray-600 hover:text-gray-900 border-2 border-transparent'" class="px-3.5 py-1.5 rounded-xl transition whitespace-nowrap">
                        تکمیل شده ({{ isset($orders) ? $orders->where('status', 'completed')->count() : 0 }})
                    </button>
                </div>
            </div>

            @if(isset($orders) && $orders->count() > 0)
                <div class="space-y-4">
                    @foreach($orders as $order)
                        <!-- کارت سفارش باکس‌دار -->
                        <div class="box-card-inner overflow-hidden transition duration-200" 
                             x-data="{ open: false }" 
                             x-show="tab === 'all' || tab === '{{ $order->status }}'">
                            
                            <!-- هدر کارت -->
                            <div @click="open = !open" class="p-4 sm:p-5 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 cursor-pointer select-none bg-white">
                                
                                <div class="flex items-center gap-4">
                                    <!-- پلاک شماره میز -->
                                    <div class="flex items-center gap-2 bg-gradient-to-r from-emerald-600 to-teal-700 text-white px-4 py-2.5 rounded-xl shadow-sm font-black text-xs tracking-wide border-2 border-emerald-800">
                                        <span>🪑</span>
                                        <span>میز {{ $order->table ? $order->table->table_number : 'نامشخص' }}</span>
                                    </div>

                                    <!-- وضعیت -->
                                    <div class="flex flex-col gap-1">
                                        <div>
                                            @if($order->status === 'pending')
                                                <span class="bg-amber-100 text-amber-900 border-2 border-amber-300 px-3 py-0.5 rounded-full text-xs font-black">⏳ در انتظار بررسی</span>
                                            @elseif($order->status === 'preparing')
                                                <span class="bg-blue-100 text-blue-900 border-2 border-blue-300 px-3 py-0.5 rounded-full text-xs font-black">🍳 در حال آماده‌سازی</span>
                                            @elseif($order->status === 'completed')
                                                <span class="bg-emerald-100 text-emerald-900 border-2 border-emerald-300 px-3 py-0.5 rounded-full text-xs font-black">✅ تکمیل شده</span>
                                            @else
                                                <span class="bg-red-100 text-red-900 border-2 border-red-300 px-3 py-0.5 rounded-full text-xs font-black">❌ لغو شده</span>
                                            @endif
                                        </div>
                                        <span class="text-gray-500 text-xs font-bold">{{ $order->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between md:justify-end w-full md:w-auto gap-6 border-t-2 md:border-t-0 pt-3 md:pt-0 border-gray-200">
                                    <div class="text-left">
                                        <span class="text-xs text-gray-500 block font-bold">مبلغ کل</span>
                                        <span class="font-black text-gray-900 text-base">
                                            {{ number_format($order->total_amount) }} <span class="text-xs text-gray-600 font-bold">تومان</span>
                                        </span>
                                    </div>

                                    <div class="flex items-center gap-2">
                                        <span class="text-xs text-emerald-800 font-black bg-emerald-100 border-2 border-emerald-300 px-3.5 py-2 rounded-xl hidden sm:inline-block">
                                            مشاهده اقلام
                                        </span>
                                        <div class="w-9 h-9 rounded-xl bg-white border-2 border-gray-300 flex items-center justify-center text-gray-700 transition-transform duration-300 shadow-sm" :class="open ? 'rotate-180 text-emerald-700 bg-emerald-50 border-emerald-400' : ''">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- بخش کشویی آکاردئون با باکس‌های کاملاً برجسته -->
                            <div x-show="open" x-collapse class="p-4 sm:p-5 border-t-2 border-gray-200 bg-slate-100 grid grid-cols-1 lg:grid-cols-2 gap-6 items-center">
                                
                                <!-- محصولات (کاملاً در چشم و خوانا) -->
                                <div class="bg-white rounded-2xl p-4 border-2 border-gray-300 shadow-sm">
                                    <h4 class="text-xs font-black text-gray-800 mb-3 flex items-center gap-2 border-b-2 border-gray-100 pb-2">
                                        <span class="text-base">🛒</span>
                                        <span>اقلام سفارش داده شده توسط این میز:</span>
                                    </h4>
                                    <div class="space-y-2.5">
                                        @foreach($order->items as $item)
                                            <div class="flex items-center justify-between text-sm py-2 px-3 bg-slate-50 border-2 border-gray-200 rounded-xl">
                                                <div class="flex items-center gap-2.5">
                                                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                                                    <span class="font-black text-gray-900 text-sm sm:text-base">{{ $item->product ? $item->product->name : 'محصول حذف شده' }}</span>
                                                </div>
                                                <span class="bg-emerald-600 text-white border-2 border-emerald-700 px-3 py-1 rounded-lg font-black text-xs shadow-sm">
                                                    {{ $item->quantity }} عدد
                                                </span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- پنل تغییر وضعیت (باکس‌دار و مشخص) -->
                                <div class="bg-white rounded-2xl p-4 border-2 border-gray-300 shadow-sm flex flex-col justify-between gap-3 h-full">
                                    <h4 class="text-xs font-black text-gray-800 flex items-center gap-2 border-b-2 border-gray-100 pb-2">
                                        <span class="text-base">⚡</span>
                                        <span>تغییر وضعیت سفارش:</span>
                                    </h4>
                                    <form action="{{ route('admin.orders.status', $order->id) }}" method="POST" @click.stop class="flex items-center gap-3 mt-auto">
                                        @csrf
                                        <select name="status" class="flex-1 bg-slate-50 border-2 border-gray-300 rounded-xl px-3.5 py-3 text-xs sm:text-sm text-gray-900 font-black focus:ring-2 focus:ring-emerald-500 cursor-pointer shadow-sm">
                                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>⏳ در انتظار بررسی</option>
                                            <option value="preparing" {{ $order->status == 'preparing' ? 'selected' : '' }}>🍳 در حال آماده‌سازی</option>
                                            <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>✅ تکمیل شده</option>
                                            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>❌ لغو شده</option>
                                        </select>
                                        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-black px-5 py-3 rounded-xl text-xs sm:text-sm shadow-md border-2 border-emerald-800 transition whitespace-nowrap">
                                            بروزرسانی
                                        </button>
                                    </form>
                                </div>

                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-16 text-gray-500 text-sm font-bold flex flex-col items-center justify-center gap-2 bg-white rounded-2xl border-2 border-dashed border-gray-300">
                    <span class="text-4xl">📭</span>
                    <span>هنوز سفارشی از طرف میزها ثبت نشده است.</span>
                </div>
            @endif
        </div>
    </main>

    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>