<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Produk | Fleurs de Nayla</title>

    <link rel="stylesheet"
        href="{{ asset('assetsAdmin/libs/bootstrap/css/bootstrap.min.css') }}">

    <link rel="stylesheet"
        href="{{ asset('assetsAdmin/libs/bootstrap-icons/bootstrap-icons.css') }}">
</head>

<body style="background: #F8F3EF;">

<div class="container py-5">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">

    <div>
        <h2 style="color: #8F6672;">Kelola Produk</h2>

        <p class="text-muted mb-0">
            Manajemen produk bunga Fleurs de Nayla
        </p>
    </div>

    <a href="{{ route('admin.dashboard') }}"
        class="btn text-white"
        style="background: #8F6672; white-space: nowrap;">

        <i class="bi bi-arrow-left"></i>
        Kembali ke Dashboard

    </a>

</div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">

            <div class="d-flex justify-content-between align-items-center">

                <h5 class="mb-0">Daftar Produk Bunga</h5>

                <a href="{{ route('admin.products.create') }}"
                    class="btn text-white"
                    style="background: #8F6672;">

                    <i class="bi bi-plus-lg"></i>
                    Tambah Produk

                </a>

            </div>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($products as $product)

                            <tr>

                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    @if($product->image)
                                        <img
                                            src="{{ asset('storage/'.$product->image) }}"
                                            width="60"
                                            height="60"
                                            style="object-fit: cover; border-radius: 8px;">
                                    @else
                                        <span class="text-muted">
                                            Tidak ada foto
                                        </span>
                                    @endif
                                </td>

                                <td>{{ $product->name }}</td>

                                <td>
                                    {{ $product->category->name ?? '-' }}
                                </td>

                                <td>
                                    Rp{{ number_format($product->price, 0, ',', '.') }}
                                </td>

                                <td>{{ $product->stock }}</td>

                                <td>
                                    @if($product->is_active)
                                        <span class="badge bg-success">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            Tidak Aktif
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex gap-2">

                                        <a href="{{ route('admin.products.edit', $product->id) }}"
                                            class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('admin.products.destroy', $product->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="btn btn-danger btn-sm">
                                                Hapus
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    Belum ada produk bunga.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{ $products->links() }}

        </div>

    </div>

</div>

</body>
</html>