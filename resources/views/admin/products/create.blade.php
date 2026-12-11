<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Produk | Fleurs de Nayla</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>

<body style="background: #F8F3EF;">

<div class="container py-5">

    <div class="mb-4">
        <h2 style="color: #8F6672;">Tambah Produk Bunga</h2>
        <p class="text-muted">
            Tambahkan koleksi bunga terbaru Fleurs de Nayla.
        </p>
    </div>

    <div class="card border-0 shadow-sm">

        <div class="card-body p-4">

            <form action="{{ route('admin.products.store') }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>

                    <input type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name') }}"
                        placeholder="Contoh: Pink Rose Bouquet"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>

                    <select name="category_id" class="form-select" required>

                        <option value="">Pilih Kategori</option>

                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi Produk</label>

                    <textarea name="description"
                        class="form-control"
                        rows="4"
                        placeholder="Deskripsikan produk bunga...">{{ old('description') }}</textarea>
                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Harga (Rp)</label>

                        <input type="number"
                            name="price"
                            class="form-control"
                            value="{{ old('price') }}"
                            min="0"
                            placeholder="Contoh: 75000"
                            required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Stok</label>

                        <input type="number"
                            name="stock"
                            class="form-control"
                            value="{{ old('stock', 0) }}"
                            min="0"
                            required>
                    </div>

                </div>

                <div class="mb-3">
                    <label class="form-label">Foto Produk</label>

                    <input type="file"
                        name="image"
                        class="form-control"
                        accept=".jpg,.jpeg,.png,.webp">

                    <small class="text-muted">
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                    </small>
                </div>

                <div class="form-check mb-4">

                    <input type="checkbox"
                        name="is_active"
                        value="1"
                        class="form-check-input"
                        id="is_active"
                        checked>

                    <label class="form-check-label" for="is_active">
                        Aktifkan produk
                    </label>

                </div>

                <div class="d-flex gap-2">

                    <button type="submit"
                        class="btn text-white"
                        style="background: #8F6672;">
                        Simpan Produk
                    </button>

                    <a href="{{ route('admin.products.index') }}"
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