<?php

namespace App\Http\Controllers;

use App\Models\Product;

class HomeController extends Controller
{
    public function beranda()
    {
        $judul = 'Fleurs de Nayla';

        $deskripsi = 'Cari bouquet bunga ready stock yang cantik, lucu dan elegan.';

        $products = Product::where('is_active', true)
            ->latest()
            ->get();

        return view('user.home', [
            'judul' => $judul,
            'deskripsi' => $deskripsi,
            'products' => $products,
        ]);
    }
}