<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'type' => 'required|in:dine_in,takeaway,delivery',
            'dining_table_id' => 'nullable|integer|exists:dining_tables,id',
            'address' => 'required_if:type,delivery|nullable|string|max:255',
            'note' => 'nullable|string|max:500',
            'coupon_code' => 'nullable|string|max:30',
            'payment_method' => 'required|in:cash,bkash,nagad,rocket,card',
            'pay_now' => 'nullable|boolean',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|exists:products,id',
            'items.*.qty' => 'required|integer|min:1|max:50',
        ]);

        $order = DB::transaction(function () use ($data, $request) {
            $products = Product::whereIn('id', collect($data['items'])->pluck('product_id'))
                ->where('is_active', true)->get()->keyBy('id');

            $lines = [];
            $subtotal = 0;
            foreach ($data['items'] as $item) {
                $product = $products->get($item['product_id']);
                abort_if(! $product, 422, 'An item in your cart is no longer available.');
                $subtotal += $product->price * $item['qty'];
                $lines[] = ['product_id' => $product->id, 'name' => $product->name, 'price' => $product->price, 'qty' => $item['qty']];
            }

            $discount = 0;
            $code = strtoupper(trim($data['coupon_code'] ?? ''));
            if ($code !== '') {
                $coupon = Coupon::where('code', $code)->where('active', true)->first();
                if (! $coupon) {
                    throw ValidationException::withMessages(['coupon_code' => 'This coupon is not valid.']);
                }
                $discount = $coupon->discountFor($subtotal);
            }

            $fee = $data['type'] === 'delivery' ? Setting::shop()['delivery_charge'] : 0;
            $total = round($subtotal + $fee - $discount, 2);
            $table = $data['type'] === 'dine_in' ? ($data['dining_table_id'] ?? null) : null;

            $order = Order::create([
                'user_id' => $request->user('sanctum')?->id,
                'code' => 'BH'.strtoupper(Str::random(6)),
                'customer_name' => $data['customer_name'],
                'phone' => $data['phone'],
                'type' => $data['type'],
                'dining_table_id' => $table,
                'address' => $data['type'] === 'delivery' ? $data['address'] : null,
                'note' => $data['note'] ?? null,
                'subtotal' => $subtotal,
                'delivery_fee' => $fee,
                'discount' => $discount,
                'coupon_code' => $code ?: null,
                'payment_method' => $data['payment_method'],
                'total' => $total,
                'paid' => ! empty($data['pay_now']) ? $total : 0,
            ]);
            $order->items()->createMany($lines);

            return $order;
        });

        return response()->json($order->load('items', 'table'), 201);
    }

    public function track(Request $request)
    {
        $data = $request->validate(['code' => 'required|string', 'phone' => 'required|string']);

        return Order::with('items', 'table')
            ->where('code', strtoupper(trim($data['code'])))
            ->where('phone', trim($data['phone']))
            ->firstOrFail();
    }
}
