<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar Pesanan | Fleurs de Nayla</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>

<body style="background: #F8F3EF;">

<div class="container py-5">

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">

    <div>
        <h2 style="color: #8F6672;">Daftar Pesanan</h2>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <p class="text-muted mb-0">
            Kelola pesanan pelanggan Fleurs de Nayla.
        </p>
    </div>

    <a href="{{ route('admin.dashboard') }}"
        class="btn text-white"
        style="background: #8F6672;">

        &larr; Kembali ke Dashboard

    </a>

</div>

    <div class="card border-0 shadow-sm">

        <div class="card-body p-4">

            <div class="table-responsive">

            <form action="{{ route('admin.orders.index') }}"
               method="GET"
               class="d-flex gap-2 mb-3">

            <input type="text"
               name="search"
               class="form-control"
               placeholder="Cari nama, nomor HP, atau alamat..."
               value="{{ request('search') }}">

            <button type="submit"
              class="btn text-white"
              style="background-color: #8F6672;">
              Cari
            </button>

            <a href="{{ route('admin.orders.index') }}"
               class="btn btn-outline-secondary">
             Reset
            </a>

            </form>

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Pembeli</th>
                            <th>Jenis Pelanggan</th>        
                            <th>No. HP</th>
                            <th>Alamat</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($orders as $order)

                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>{{ $order->customer_name }}</td>

                                <td>
                                 @if ($order->user_id)
                                <span class="badge bg-success">
                                  Terdaftar
                                </span>
                                 @else
                                <span class="badge bg-secondary">
                                  Guest
                                </span>
                                 @endif
                                </td>

                                <td>{{ $order->phone }}</td>

                                <td>{{ $order->address }}</td>

                                <td>
                                    Rp {{ number_format($order->total, 0, ',', '.') }}
                                </td>

                                <td>

                                    <form action="{{ route('admin.orders.updateStatus', $order->id) }}"
                                        method="POST">

                                        @csrf
                                        @method('PATCH')

                                        <select name="status"
                                            class="form-select form-select-sm"
                                            onchange="this.form.submit()">

                                            <option value="pending"
                                                {{ $order->status == 'pending' ? 'selected' : '' }}>
                                                Pending
                                            </option>

                                            <option value="diproses"
                                                {{ $order->status == 'diproses' ? 'selected' : '' }}>
                                                Diproses
                                            </option>

                                            <option value="selesai"
                                                {{ $order->status == 'selesai' ? 'selected' : '' }}>
                                                Selesai
                                            </option>

                                            <option value="dibatalkan"
                                                {{ $order->status == 'dibatalkan' ? 'selected' : '' }}>
                                                Dibatalkan
                                            </option>

                                        </select>

                                        <button type="submit"
                                            class="btn btn-sm btn-outline-secondary mt-2">
                                            Simpan Status
                                        </button>

                                    </form>

                                </td>

                                <td>
                                    <a href="{{ route('admin.orders.show', $order->id) }}"
                                        class="btn btn-sm text-white"
                                        style="background: #8F6672;">
                                        Detail
                                    </a>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center">
                                    Belum ada pesanan.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

</body>
</html>