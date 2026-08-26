<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>منوی دیجیتال - کافه آرتا</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { background-color: #FAF6ED; font-family: Tahoma, sans-serif; }
        .bg-cafe-green { background-color: #0B4619; }
        .text-cafe-green { color: #0B4619; }
        .border-cafe-gold { border-color: #C5A059; }
        .text-cafe-gold { color: #C5A059; }
    </style>
</head>
<body class="min-h-screen flex flex-col items-center py-6 px-3 sm:px-6 pb-28" 
    x-data="{ 
        activeCategory: {{ $categories->isNotEmpty() ? $categories->first()->id : 'null' }},
        cart: [],
        showCartModal: false,
        
        addToCart(product) {
            let existing = this.cart.find(item => item.id === product.id);
            if (existing) {
                existing.quantity++;
            } else {
                this.cart.push({
                    id: product.id,
                    name: product.name,
                    price: product.price,
                    quantity: 1
                });
            }
        },

        increaseQuantity(productId) {
            let item = this.cart.find(i => i.id === productId);
            if (item) item.quantity++;
        },

        decreaseQuantity(productId) {
            let index = this.cart.findIndex(i => i.id === productId);
            if (index > -1) {
                this.cart[index].quantity--;
                if (this.cart[index].quantity <= 0) {
                    this.cart.splice(index, 1);
                }
            }
        },

        get totalItemsCount() {
            return this.cart.reduce((sum, item) => sum + item.quantity, 0);
        },

        get totalPrice() {
            return this.cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        },

        submitOrder() {
            if (this.cart.length === 0) return;

            fetch('{{ route('customer.order.submit') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=&quot;csrf-token&quot;]').getAttribute('content')
                },
                body: JSON.stringify({ items: this.cart })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    this.cart = [];
                    this.showCartModal = false;
                } else {
                    alert(data.message || 'خطا در ثبت سفارش');
                }
            })
            .catch(err => {
                alert('خطا در ارتباط با سرور');
            });
        }
    }">

    <!-- هدر منو -->
    <div class="w-full max-w-lg bg-cafe-green text-white rounded-2xl shadow-xl p-5 sm:p-6 text-center border-2 border-cafe-gold mb-6">
        <h1 class="text-2xl sm:text-3xl font-bold tracking-wider mb-1">ARTA CAFE</h1>
        <p class="text-xs text-amber-200 tracking-widest mb-3">COFFEE • DESSERT • HANDMADE</p>
        <div class="inline-block bg-amber-500 text-cafe-green font-bold text-xs sm:text-sm px-4 py-1 rounded-full shadow">
            میز شماره {{ $table->table_number }}
        </div>
    </div>

    <!-- نوار تب‌های دسته‌بندی -->
    <div class="w-full max-w-lg mb-6">
        <div class="flex overflow-x-auto space-x-3 space-x-reverse pb-2 scrollbar-none">
            @foreach($categories as $category)
                <button @click="activeCategory = {{ $category->id }}"
                        :class="activeCategory === {{ $category->id }} ? 'bg-cafe-green text-white border-amber-400 shadow-lg scale-105' : 'bg-white text-gray-700 border-cafe-gold hover:bg-amber-50'"
                        class="flex items-center flex-shrink-0 px-4 py-2 rounded-xl border-2 transition-all duration-200 cursor-pointer">
                    
                    @if($category->image_path)
                        <img src="{{ asset('storage/' . $category->image_path) }}" alt="{{ $category->name }}" class="w-7 h-7 rounded-full object-cover ml-2 border border-amber-300">
                    @endif
                    
                    <span class="font-bold text-sm">{{ $category->name }}</span>
                </button>
            @endforeach
        </div>
    </div>

    <!-- لیست محصولات -->
    <main class="w-full max-w-lg space-y-4">
        @forelse($categories as $category)
            <div x-show="activeCategory === {{ $category->id }}" 
                 class="bg-white rounded-2xl shadow-md border border-cafe-gold p-4 sm:p-6 transition-all duration-300">
                
                <h2 class="text-lg sm:text-xl font-bold text-cafe-green border-b-2 border-amber-200 pb-2 mb-4 text-center">
                    {{ $category->name }}
                </h2>

                <div class="space-y-4">
                    @forelse($category->products as $product)
                        <div class="flex items-center justify-between border-b border-dashed border-gray-200 pb-3 gap-3 {{ !$product->is_active ? 'opacity-60' : '' }}">
                            
                            <!-- عکس محصول -->
                            <div class="relative flex-shrink-0">
                                @if($product->image_path)
                                    <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="w-16 h-16 sm:w-20 sm:h-20 rounded-xl object-cover border border-cafe-gold shadow-sm">
                                @else
                                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-xl bg-gray-100 flex items-center justify-center text-gray-400 text-xs border border-gray-200">
                                        بدون عکس
                                    </div>
                                @endif

                                @if(!$product->is_active)
                                    <span class="absolute inset-0 bg-black/40 rounded-xl flex items-center justify-center text-[10px] text-white font-bold">ناموجود</span>
                                @endif
                            </div>

                            <!-- اطلاعات محصول -->
                            <div class="flex-1">
                                <h3 class="font-bold text-gray-800 text-sm sm:text-base">{{ $product->name }}</h3>
                                @if($product->description)
                                    <p class="text-xs text-gray-500 mt-1 leading-relaxed">{{ $product->description }}</p>
                                @endif
                                <div class="text-amber-800 font-bold text-xs sm:text-sm mt-1">
                                    @if($product->is_active)
                                        {{ number_format($product->price) }} <span class="text-[10px] text-gray-500 font-normal">تومان</span>
                                    @else
                                        <span class="text-xs text-red-500 font-medium">اتتمام موجودی</span>
                                    @endif
                                </div>
                            </div>

                            <!-- دکمه افزودن به سبد -->
                            @if($product->is_active)
                                <div>
                                    <button @click="addToCart({ id: {{ $product->id }}, name: '{{ $product->name }}', price: {{ $product->price }} })"
                                            class="bg-cafe-green text-white px-3 py-1.5 rounded-xl text-xs font-bold hover:bg-emerald-900 transition shadow">
                                        + افزودن
                                    </button>
                                </div>
                            @endif

                        </div>
                    @empty
                        <p class="text-center text-gray-400 text-xs sm:text-sm py-4">محصولی در این دسته‌بندی موجود نیست.</p>
                    @endforelse
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl shadow-md border border-cafe-gold p-6 text-center text-gray-500 text-sm">
                منوی کافه در حال به‌روزرسانی است...
            </div>
        @endforelse
    </main>

    <!-- نوار شناور سبد خرید در پایین صفحه -->
    <div x-show="totalItemsCount > 0" 
         class="fixed bottom-0 left-0 right-0 bg-cafe-green text-white p-4 shadow-2xl border-t-2 border-cafe-gold flex items-center justify-between max-w-lg mx-auto rounded-t-2xl transition-all duration-300 z-50">
        <div class="flex items-center gap-2">
            <span class="bg-amber-500 text-cafe-green font-bold text-xs px-2.5 py-1 rounded-full" x-text="totalItemsCount"></span>
            <span class="text-sm font-bold">محصول در سبد خرید</span>
        </div>
        <button @click="showCartModal = true" class="bg-amber-500 text-cafe-green font-bold px-4 py-2 rounded-xl text-sm shadow hover:bg-amber-400 transition">
            مشاهده سبد و ثبت سفارش
        </button>
    </div>

    <!-- مدال سبد خرید -->
    <div x-show="showCartModal" class="fixed inset-0 bg-black/60 flex items-center justify-center p-4 z-50" style="display: none;">
        <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl border-2 border-cafe-gold p-5 flex flex-col max-h-[85vh]">
            <div class="flex justify-between items-center border-b pb-3 mb-3">
                <h3 class="font-bold text-cafe-green text-lg">سبد خرید میز شماره {{ $table->table_number }}</h3>
                <button @click="showCartModal = false" class="text-gray-400 hover:text-gray-600 font-bold text-lg">&times;</button>
            </div>

            <!-- لیست اقلام سبد -->
            <div class="overflow-y-auto flex-1 space-y-3 pr-1">
                <template x-for="item in cart" :key="item.id">
                    <div class="flex items-center justify-between bg-gray-50 p-3 rounded-xl border border-gray-100">
                        <div>
                            <h4 class="font-bold text-gray-800 text-sm" x-text="item.name"></h4>
                            <span class="text-xs text-amber-800 font-bold" x-text="(item.price * item.quantity).toLocaleString() + ' تومان'"></span>
                        </div>
                        <div class="flex items-center gap-2">
                            <button @click="decreaseQuantity(item.id)" class="bg-gray-200 text-gray-700 w-7 h-7 rounded-lg font-bold flex items-center justify-center hover:bg-gray-300">-</button>
                            <span class="text-sm font-bold w-5 text-center" x-text="item.quantity"></span>
                            <button @click="increaseQuantity(item.id)" class="bg-cafe-green text-white w-7 h-7 rounded-lg font-bold flex items-center justify-center hover:bg-emerald-900">+</button>
                        </div>
                    </div>
                </template>
            </div>

            <!-- جمع کل و دکمه نهایی -->
            <div class="border-t pt-4 mt-4">
                <div class="flex justify-between items-center mb-4 font-bold text-gray-800">
                    <span>مبلغ کل قابل پرداخت:</span>
                    <span class="text-cafe-green text-base" x-text="totalPrice.toLocaleString() + ' تومان'"></span>
                </div>
                <button @click="submitOrder()" class="w-full bg-cafe-green text-white py-3 rounded-xl font-bold hover:bg-emerald-900 transition shadow-lg text-center">
                    تایید و ثبت نهایی سفارش
                </button>
            </div>
        </div>
    </div>

    <!-- فوتر -->
    <footer class="mt-8 text-center text-xs text-gray-500">
        طراحی شده برای کافه آرتا &copy; 2026
    </footer>

</body>
</html>