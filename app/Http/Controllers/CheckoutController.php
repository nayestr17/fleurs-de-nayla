<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    // Menampilkan halaman checkout
public function index()
{
    $cart = session()->get('cart', []);

    if (empty($cart)) {
        return redirect()->route('user.beranda');
    }

    // Memeriksa stok sebelum masuk checkout
    foreach ($cart as $id => $item) {

        $product = Product::find($id);

        if (!$product || !$product->is_active) {
            return redirect()
                ->route('user.beranda')
                ->with('error', 'Produk sudah tidak tersedia!');
        }

        if ($product->stock <= 0) {
            return redirect()
                ->route('user.beranda')
                ->with('error', 'Maaf, stok '
                    . $product->name . ' sudah habis!');
        }

        if ($item['quantity'] > $product->stock) {
            return redirect()
                ->route('user.beranda')
                ->with('error', 'Stok '
                    . $product->name . ' tidak mencukupi!');
        }
    }

    return view('user.checkout', compact('cart'));
}

    // Menyimpan pesanan
    public function store(Request $request)
    {
        // Validasi data pelanggan
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20|regex:/^[0-9+\-\s()]{10,20}$/',
            'address' => 'required|string|max:1000',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('user.beranda');
        }

        // Memproses pesanan menggunakan transaksi database
        $hasil = DB::transaction(function () use ($cart, $validated, $request) {

            $total = 0;
            $products = [];

            // Memeriksa produk dan stok
            foreach ($cart as $id => $item) {

                $quantity = filter_var(
                    $item['quantity'] ?? null,
                    FILTER_VALIDATE_INT
                );

                if ($quantity === false || $quantity < 1) {
                    return back()->with(
                        'error',
                        'Jumlah produk tidak valid!'
                    );
                }

                // Mengunci data produk saat memeriksa stok
                $product = Product::whereKey($id)
                    ->lockForUpdate()
                    ->first();

                if (
                    !$product ||
                    !$product->is_active ||
                    $product->stock < $quantity
                ) {
                    return back()->with(
                        'error',
                        'Produk tidak tersedia atau stok tidak mencukupi!'
                    );
                }

                $subtotal = $product->price * $quantity;

                $total += $subtotal;

                $products[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                ];
            }

            // Membuat pesanan
            $order = Order::create([
            'user_id' => $request->user()?->id,
            'customer_name' => $validated['customer_name'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'total' => $total,
            'status' => 'pending',
            ]);

            // Menyimpan detail pesanan dan mengurangi stok
            foreach ($products as $item) {

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product']->id,
                    'quantity' => $item['quantity'],
                    'price' => $item['product']->price,
                    'subtotal' => $item['subtotal'],
                ]);

                $item['product']->decrement(
                    'stock',
                    $item['quantity']
                );
            }

            return true;
        });

        // Jika pemeriksaan gagal, kembali ke halaman sebelumnya
        if ($hasil !== true) {
            return $hasil;
        }

        // Mengosongkan keranjang setelah pesanan berhasil
        session()->forget('cart');

        return redirect()
            ->route('user.beranda')
            ->with('success', 'Pesanan berhasil dibuat!');
    }
}