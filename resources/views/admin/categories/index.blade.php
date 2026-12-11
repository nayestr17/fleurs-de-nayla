<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Kategori | Fleurs de Nayla</title>

    <link rel="stylesheet"
        href="{{ asset('assetsAdmin/libs/bootstrap/css/bootstrap.min.css') }}">
</head>

<body style="background: #F8F3EF;">

<div class="container py-4 py-md-5">

    <!-- HEADER -->
    <div class="d-flex flex-column flex-md-row
                justify-content-between align-items-md-center gap-3 mb-4">

        <div>
            <h2 style="color: #8F6672;">
                Kelola Kategori Bunga
            </h2>

            <p class="text-muted mb-0">
                Atur kategori produk Fleurs de Nayla.
            </p>
        </div>

        <a href="{{ route('admin.dashboard') }}"
            class="btn btn-outline-secondary">
            ← Kembali ke Dashboard
        </a>

    </div>


    <!-- NOTIFIKASI -->
    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show">

            {{ session('success') }}

            <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
            </button>

        </div>

    @endif


    <!-- DAFTAR KATEGORI -->
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">

            <div class="d-flex flex-column flex-sm-row
                        justify-content-between align-items-sm-center gap-3">

                <h5 class="mb-0">
                    Daftar Kategori
                </h5>

                <a href="{{ route('admin.categories.create') }}"
                    class="btn text-white"
                    style="background: #8F6672;">

                    + Tambah Kategori

                </a>

            </div>

        </div>


        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>


                    <tbody>

                        @forelse($categories as $category)

                            <tr>

                                <td>
                                    {{ $categories->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    {{ $category->name }}
                                </td>

                                <td>
                                    {{ $category->description ?? '-' }}
                                </td>

                                <td>

                                    <div class="d-flex flex-wrap gap-2">

                                        <a href="{{ route('admin.categories.edit', $category->id) }}"
                                            class="btn btn-warning btn-sm">
                                            Edit
                                        </a>


                                        <form
                                            action="{{ route('admin.categories.destroy', $category->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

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
                                <td colspan="4" class="text-center py-4">

                                    Belum ada kategori.

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            <!-- PAGINATION -->
            <div class="mt-3">

                {{ $categories->links() }}

            </div>

        </div>

    </div>

</div>


<script src="{{ asset('assetsAdmin/libs/bootstrap/js/bootstrap.bundle.min.js') }}">
</script>

</body>
</html>