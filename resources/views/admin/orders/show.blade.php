<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Pesanan | Fleurs de Nayla</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>

<body style="background: #F8F3EF;">

<div class="container py-4 py-md-5">

    <!-- HEADER -->
    <div class="d-flex flex-column flex-md-row
                justify-content-between align-items-md-center gap-3 mb-4">

        <div>
            <h2 style="color: #8F6672;">
                Detail Pesanan
            </h2>

            <p class="text-muted mb-0">
                Informasi lengkap pesanan pelanggan Fleurs de Nayla.
            </p>
        </div>

        <a href="{{ route('admin.orders.index') }}"
            class="btn btn-outline-secondary">

            &larr; Kembali ke Daftar Pesanan

        </a>

    </div>


    <!-- INFORMASI PEMBELI -->
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body p-4">

            <h4 class="mb-4" style="color: #8F6672;">
                Informasi Pembeli
            </h4>

            <p>
                <strong>Nama:</strong>
                {{ $order->customer_name }}
            </p>

            <p>
                <strong>Nomor HP:</strong>
                {{ $order->phone }}
            </p>

            <p>
                <strong>Alamat:</strong>
                {{ $order->address }}
            </p>

            <p class="mb-0">
                <strong>Status:</strong>
                {{ ucfirst($order->status) }}
            </p>

        </div>

    </div>


    <!-- DAFTAR PRODUK -->
    <div class="card border-0 shadow-sm">

        <div class="card-body p-4">

            <h4 class="mb-4" style="color: #8F6672;">
                Produk yang Dipesan
            </h4>

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">

                        <tr>
                            <th>No</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($order->items as $item)

                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    {{ $item->product->name ?? 'Produk tidak tersedia' }}
                                </td>

                                <td>
                                    Rp{{ number_format($item->price, 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ $item->quantity }}
                                </td>

                                <td>
                                    Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    Belum ada produk dalam pesanan ini.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            <!-- TOTAL PEMBAYARAN -->
            <div class="text-end mt-4">

                <h5>
                    Total Pembayaran:

                    <span style="color: #8F6672;">
                        Rp{{ number_format($order->total, 0, ',', '.') }}
                    </span>
                </h5>

            </div>

        </div>

    </div>

</div>

</body>
</html>