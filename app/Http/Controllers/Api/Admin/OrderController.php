<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        return Order::with('items', 'table')->latest()->limit(100)->get();
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate(['status' => 'required|in:pending,preparing,ready,completed,cancelled']);
        $order->update($data);

        return $order->load('items', 'table');
    }

    public function destroy(Order $order)
    {
        $order->delete();

        return response()->noContent();
    }
}
