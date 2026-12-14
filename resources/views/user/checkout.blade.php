<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Checkout | Fleurs de Nayla</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>

<body style="background: #F8F3EF;">

<div class="container py-4 py-md-5">

    <!-- HEADER -->
    <div class="mb-4">

        <h2 style="color: #8F6672;">
            Checkout Pesanan
        </h2>

        <p class="text-muted">
            Lengkapi data diri untuk melanjutkan pemesanan bunga.
        </p>

    </div>


    <div class="row g-4">

        <!-- FORM PEMBELI -->
        <div class="col-md-7">

            <div class="card border-0 shadow-sm">

                <div class="card-body p-4">

                    <h4 class="mb-4">
                        Informasi Pembeli
                    </h4>


                    <!-- PESAN ERROR STOK -->
                    @if(session('error'))

                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>

                    @endif


                    <form action="{{ route('checkout.store') }}"
                        method="POST">

                        @csrf


                        <!-- NAMA -->
                        <div class="mb-3">

                            <label class="form-label">
                                Nama Lengkap
                            </label>

                            <input type="text"
                                name="customer_name"
                                class="form-control @error('customer_name') is-invalid @enderror"
                                placeholder="Masukkan nama lengkap"
                                value="{{ old('customer_name', Auth::user()?->name) }}"
                                required>

                            @error('customer_name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        <!-- NOMOR HP -->
                        <div class="mb-3">

                            <label class="form-label">
                                Nomor HP
                            </label>

                            <input type="tel"
                                name="phone"
                                class="form-control @error('phone') is-invalid @enderror"
                                placeholder="Contoh: 08123456789"
                                value="{{ old('phone') }}"
                                maxlength="20"
                                inputmode="tel"
                                required>

                            @error('phone')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        <!-- ALAMAT -->
                        <div class="mb-3">

                            <label class="form-label">
                                Alamat Pengiriman
                            </label>

                            <textarea name="address"
                                class="form-control @error('address') is-invalid @enderror"
                                rows="4"
                                maxlength="1000"
                                placeholder="Masukkan alamat lengkap"
                                required>{{ old('address') }}</textarea>

                            @error('address')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        <!-- TOMBOL -->
                        <button type="submit"
                            class="btn text-white"
                            style="background: #8F6672;">

                            Buat Pesanan

                        </button>

                        <a href="{{ route('user.beranda') }}"
                            class="btn btn-outline-secondary">

                            Kembali

                        </a>

                    </form>

                </div>

            </div>

        </div>


        <!-- RINGKASAN PESANAN -->
        <div class="col-md-5">

            <div class="card border-0 shadow-sm">

                <div class="card-body p-4">

                    <h4 class="mb-4">
                        Ringkasan Pesanan
                    </h4>


                    @php
                        $total = 0;
                    @endphp


                    @foreach($cart as $item)

                        @php
                            $subtotal = $item['price'] * $item['quantity'];
                            $total += $subtotal;
                        @endphp


                        <div class="d-flex justify-content-between gap-3 mb-3">

                            <div>

                                <strong>
                                    {{ $item['name'] }}
                                </strong>

                                <br>

                                <small class="text-muted">
                                    {{ $item['quantity'] }} buah
                                </small>

                            </div>

                            <span class="text-nowrap">

                                Rp {{ number_format($subtotal, 0, ',', '.') }}

                            </span>

                        </div>

                    @endforeach


                    <hr>


                    <!-- TOTAL -->
                    <div class="d-flex justify-content-between gap-2">

                        <strong>
                            Total Pembayaran
                        </strong>

                        <strong style="color: #8F6672;">

                            Rp {{ number_format($total, 0, ',', '.') }}

                        </strong>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>