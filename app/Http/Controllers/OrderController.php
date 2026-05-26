<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // createOrder() + insertOrderItem()
    public function store(Request $request) {
        $orderNumber = date('YmdHis') . rand(1000, 9999);

        $order = Order::create([
            'user_id'          => $request->user()->id,
            'order_number'     => $orderNumber,
            'total_amount'     => $request->total_amount,
            'payment_method'   => $request->payment_method,
            'payment_status'   => 'pending',
            'customer_name'    => $request->customer_name,
            'customer_address' => $request->customer_address,
        ]);

        // Simpan semua item pesanan
        foreach ($request->items as $item) {
            OrderItem::create([
                'order_id'     => $order->id,
                'product_id'   => $item['product_id'],
                'product_name' => $item['name'],
                'price'        => $item['price'],
                'quantity'     => $item['quantity'],
            ]);

            // Kurangi stok produk
            Product::where('id', $item['product_id'])
                   ->decrement('stock', $item['quantity']);
        }

        return response()->json(['message' => 'Order berhasil dibuat', 'order' => $order], 201);
    }

    // getOrderById()
    public function show($id) {
        $order = Order::with('items')->find($id);
        if (!$order) return response()->json(['message' => 'Order tidak ditemukan'], 404);
        return response()->json($order);
    }

    // getOrdersByUser()
    public function byUser(Request $request) {
        $orders = Order::with('items')
                       ->where('user_id', $request->user()->id)
                       ->orderBy('created_at', 'desc')
                       ->get();
        return response()->json($orders);
    }

    // updateOrderStatus()
    public function updateStatus(Request $request, $id) {
        $order = Order::find($id);
        if (!$order) return response()->json(['message' => 'Order tidak ditemukan'], 404);

        $order->update([
            'payment_status'   => $request->payment_status,
            'payment_method'   => $request->payment_method ?? $order->payment_method,
        ]);
        return response()->json(['message' => 'Status order diperbarui', 'order' => $order]);
    }
}