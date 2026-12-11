<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Kategori | Fleurs de Nayla</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>

<body style="background: #F8F3EF;">

<div class="container py-5">

    <div class="mb-4">
        <h2 style="color: #8F6672;">Tambah Kategori Bunga</h2>

        <p class="text-muted">
            Tambahkan kategori baru Fleurs de Nayla.
        </p>
    </div>

    <div class="card border-0 shadow-sm">

        <div class="card-body p-4">

            <form action="{{ route('admin.categories.store') }}"
                method="POST">

                @csrf

                <div class="mb-3">

                    <label class="form-label">Nama Kategori</label>

                    <input type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name') }}"
                        placeholder="Contoh: Bouquet"
                        required>

                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                </div>

                <div class="mb-4">

                    <label class="form-label">Deskripsi Kategori</label>

                    <textarea name="description"
                        class="form-control"
                        rows="4"
                        placeholder="Jelaskan kategori bunga...">{{ old('description') }}</textarea>

                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                </div>

                <div class="d-flex gap-2">

                    <button type="submit"
                        class="btn text-white"
                        style="background: #8F6672;">

                        Simpan Kategori

                    </button>

                    <a href="{{ route('admin.categories.index') }}"
                        class="btn btn-outline-secondary">

                        Batal

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

</body>
</html>