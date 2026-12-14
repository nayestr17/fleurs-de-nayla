<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    // Menampilkan keranjang
    public function index()
    {
        $cart = session()->get('cart', []);

        return view('user.cart', compact('cart'));
    }

    // Mengambil data keranjang
    public function data()
    {
        $cart = session()->get('cart', []);

        return response()->json($cart);
    }

    // Menambahkan produk
    public function add(Request $request)
    {
$product = Product::findOrFail($request->id);

$cart = session()->get('cart', []);

// Memeriksa ketersediaan produk
if (!$product->is_active) {
    return response()->json([
        'success' => false,
        'message' => 'Produk tidak tersedia!'
    ], 422);
}

// Memeriksa apakah stok habis
if ($product->stock <= 0) {
    return response()->json([
        'success' => false,
        'message' => 'Maaf, stok produk sudah habis!'
    ], 422);
}

// Memeriksa jumlah produk dalam keranjang
$jumlah = $cart[$product->id]['quantity'] ?? 0;

if ($jumlah >= $product->stock) {
    return response()->json([
        'success' => false,
        'message' => 'Maaf, jumlah pesanan melebihi stok yang tersedia!'
    ], 422);
}

if (isset($cart[$product->id])) {

            $cart[$product->id]['quantity']++;
        } else {
            $cart[$product->id] = [
                'name' => $product->name,
                'price' => $product->price,
                'image' => $product->image,
                'quantity' => 1
            ];
        }

        session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan!',
            'cart' => $cart
        ]);
    }

    // Mengubah jumlah produk
public function update(Request $request, $id)
{
    $request->validate([
        'quantity' => 'required|integer|min:1'
    ]);

    $product = Product::findOrFail($id);

    $cart = session()->get('cart', []);

    // Memeriksa stok produk
    if (!$product->is_active || $product->stock <= 0) {
        return response()->json([
            'success' => false,
            'message' => 'Maaf, produk sudah tidak tersedia!'
        ], 422);
    }

    // Memeriksa jumlah pesanan
    if ($request->quantity > $product->stock) {
        return response()->json([
            'success' => false,
            'message' => 'Stok tidak mencukupi! Stok tersedia: '
                . $product->stock
        ], 422);
    }

    if (isset($cart[$id])) {
        $cart[$id]['quantity'] = $request->quantity;
    }

    session()->put('cart', $cart);

    return response()->json([
        'success' => true,
        'cart' => $cart
    ]);
}

    // Menghapus produk
    public function remove($id)
    {
        $cart = session()->get('cart', []);

        unset($cart[$id]);

        session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'cart' => $cart
        ]);
    }
}