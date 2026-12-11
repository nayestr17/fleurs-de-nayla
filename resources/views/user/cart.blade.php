<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Keranjang Belanja | Fleurs de Nayla</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>

<body style="background: #F8F3EF;">

<div class="container py-5">

    <h2 style="color: #8F6672;">Keranjang Belanja</h2>

    <p class="text-muted">Daftar produk pilihan Anda.</p>

    <div class="card border-0 shadow-sm mt-4">
        <div class="card-body p-4">

            @php
                $total = 0;
            @endphp

            @forelse($cart as $id => $item)

                @php
                    $subtotal = $item['price'] * $item['quantity'];
                    $total += $subtotal;
                @endphp

                <div class="d-flex justify-content-between align-items-center border-bottom py-3">

                    <div>
                        <h5>{{ $item['name'] }}</h5>

                        <p class="text-muted mb-1">
                            Rp{{ number_format($item['price'], 0, ',', '.') }}
                        </p>

                        <small>Jumlah: {{ $item['quantity'] }}</small>
                    </div>

                    <div class="text-end">

                        <strong>
                            Rp{{ number_format($subtotal, 0, ',', '.') }}
                        </strong>

                        <form action="{{ route('cart.remove', $id) }}"
                            method="POST" class="mt-2">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm">
                                Hapus
                            </button>

                        </form>

                    </div>

                </div>

            @empty

                <p class="text-center text-muted py-4">
                    Keranjang belanja masih kosong.
                </p>

            @endforelse

            <div class="text-end mt-4">

                <h5>
                    Total:
                    <span style="color: #8F6672;">
                        Rp{{ number_format($total, 0, ',', '.') }}
                    </span>
                </h5>

                <a href="{{ route('user.beranda') }}"
                    class="btn btn-outline-secondary mt-3">
                    Kembali Belanja
                </a>

            </div>

        </div>
    </div>

</div>

</body>
</html>