<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Table;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MenuController extends Controller
{
    public function show($token)
    {
        // پیدا کردن میز با توکن اختصاصی
        $table = Table::where('token', $token)->firstOrFail();
        
        // ذخیره شناسه میز در سشن برای استفاده در زمان ثبت سفارش
        session(['current_table_id' => $table->id, 'current_restaurant_id' => $table->restaurant_id]);

        // دریافت دسته‌بندی‌ها و محصولات کافه
        $categories = Category::where('restaurant_id', $table->restaurant_id)
            ->with('products')
            ->orderBy('sort_order')
            ->get();

        return view('customer.menu', compact('table', 'categories'));
    }

    public function storeOrder(Request $request)
    {
        $tableId = session('current_table_id');
        $restaurantId = session('current_restaurant_id');

        if (!$tableId || !$restaurantId) {
            return response()->json(['success' => false, 'message' => 'جلسه میز منقضی شده است. لطفا دوباره QR کد را اسکن کنید.'], 400);
        }

        $items = $request->input('items', []);

        if (empty($items)) {
            return response()->json(['success' => false, 'message' => 'سبد خرید شما خالی است.'], 400);
        }

        try {
            DB::beginTransaction();

            // محاسبه مبلغ کل و ثبت سفارش
            $totalAmount = 0;
            foreach ($items as $item) {
                $totalAmount += $item['price'] * $item['quantity'];
            }

            $order = Order::create([
                'restaurant_id' => $restaurantId,
                'table_id' => $tableId,
                'total_amount' => $totalAmount,
                'status' => 'pending', // وضعیت اولیه
            ]);

            foreach ($items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);
            }

            DB::commit();

            // پاک کردن اطلاعات سشن مربوط به سبد (در صورت نیاز)
            return response()->json(['success' => true, 'message' => 'سفارش شما با موفقیت ثبت شد.', 'order_id' => $order->id]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'خطایی در ثبت سفارش رخ داد.'], 500);
        }
    }
}