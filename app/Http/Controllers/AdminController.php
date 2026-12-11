<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;

class AdminController extends Controller
{
    public function dashboard()
    {
        // =====================================
        // STATISTIK PENDAPATAN DAN PESANAN
        // =====================================

        $totalPendapatan = Order::where('status', 'selesai')
            ->sum('total');

        $totalPesanan = Order::count();

        $pesananTerbaru = Order::latest()
            ->take(5)
            ->get();


        // =====================================
        // STATISTIK PRODUK
        // =====================================

        $totalProduk = Product::count();

        $produkTersedia = Product::where('stock', '>', 0)
            ->where('is_active', 1)
            ->count();

        $produkTerjual = OrderItem::whereHas('order', function ($query) {
            $query->where('status', 'selesai');
        })->sum('quantity');

        $stokMenipis = Product::where('stock', '<=', 5)
            ->count();

        $totalStok = Product::sum('stock');


        // =====================================
        // PERSENTASE PRODUK
        // =====================================

        $persentaseTotalProduk = $totalProduk > 0 ? 100 : 0;

        $persentaseProdukTersedia = $totalProduk > 0
            ? round(($produkTersedia / $totalProduk) * 100)
            : 0;

        $totalUnit = $totalStok + $produkTerjual;

        $persentaseProdukTerjual = $totalUnit > 0
            ? round(($produkTerjual / $totalUnit) * 100)
            : 0;

        $persentaseStokMenipis = $totalProduk > 0
            ? round(($stokMenipis / $totalProduk) * 100)
            : 0;


        // =====================================
        // DATA GRAFIK TAHUNAN
        // =====================================

        $tahunGrafik = now()->year;

        // Pendapatan setiap bulan
        $pendapatanBulanan = array_fill(0, 12, 0);

        $hasilPendapatan = Order::selectRaw(
            'MONTH(created_at) as bulan, SUM(total) as total'
        )
            ->where('status', 'selesai')
            ->whereYear('created_at', $tahunGrafik)
            ->groupByRaw('MONTH(created_at)')
            ->pluck('total', 'bulan');

        foreach ($hasilPendapatan as $bulan => $total) {
            $pendapatanBulanan[(int) $bulan - 1] = (float) $total;
        }


        // Jumlah pesanan setiap bulan
        $pesananBulanan = array_fill(0, 12, 0);

        $hasilPesanan = Order::selectRaw(
            'MONTH(created_at) as bulan, COUNT(*) as jumlah'
        )
            ->whereYear('created_at', $tahunGrafik)
            ->groupByRaw('MONTH(created_at)')
            ->pluck('jumlah', 'bulan');

        foreach ($hasilPesanan as $bulan => $jumlah) {
            $pesananBulanan[(int) $bulan - 1] = (int) $jumlah;
        }


        // =====================================
        // PESANAN BERDASARKAN STATUS
        // =====================================

        $dataStatus = Order::selectRaw(
            'status, COUNT(*) as jumlah'
        )
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        $namaStatus = [
            'pending' => 'Menunggu',
            'diproses' => 'Diproses',
            'dikirim' => 'Dikirim',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
        ];

        $labelStatusPesanan = [];
        $jumlahPesananPerStatus = [];

        foreach ($dataStatus as $status => $jumlah) {

            $labelStatusPesanan[] = $namaStatus[$status]
                ?? ucfirst(str_replace('_', ' ', $status));

            $jumlahPesananPerStatus[] = (int) $jumlah;
        }


        // =====================================
        // TAMPILKAN DASHBOARD
        // =====================================

        return view('admin.dashboard', compact(
            'totalPendapatan',
            'totalPesanan',
            'pesananTerbaru',
            'totalProduk',
            'produkTersedia',
            'produkTerjual',
            'stokMenipis',
            'persentaseTotalProduk',
            'persentaseProdukTersedia',
            'persentaseProdukTerjual',
            'persentaseStokMenipis',
            'pendapatanBulanan',
            'pesananBulanan',
            'labelStatusPesanan',
            'jumlahPesananPerStatus',
            'tahunGrafik'
        ));
    }
}