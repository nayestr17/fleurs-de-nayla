<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Menampilkan daftar pesanan
    public function index()
    {
        $orders = Order::with('items.product')
            ->latest()
            ->get();

        return view('admin.orders.index', compact('orders'));
    }

// Menampilkan detail pesanan
public function show(Order $order)
{
    $order->load('items.product');

    return view('admin.orders.show', compact('order'));
}

    // Mengubah status pesanan
public function updateStatus(Request $request, Order $order)
{
    $request->validate([
        'status' => 'required|in:pending,diproses,selesai,dibatalkan'
    ]);

    $order->status = $request->status;

    $order->save();

    return redirect()
        ->route('admin.orders.index')
        ->with('success', 'Status pesanan berhasil diperbarui!');
}
}