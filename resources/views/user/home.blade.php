<!DOCTYPE html>
<html lang="id">
<head>
  <script>document.documentElement.classList.add('js')</script>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Fleurs de Nayla &mdash; Toko Bunga &amp; Florist</title>
  <meta name="description" content="Fleurs de Nayla menghadirkan rangkaian bunga segar yang dirangkai dengan penuh perhatian untuk setiap momen istimewa.">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
  
<link rel="stylesheet" href="{{ asset('assetsUser/css/vendor/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('assetsUser/css/style.css') }}">

<style>
/* ===== TAMPILAN PRODUK ===== */
#featured-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    gap: 24px;
    align-items: stretch;
}

#featured-grid .product-card {
    display: flex;
    flex-direction: column;
    width: 100%;
    min-width: 0;
    height: 100%;
    overflow: hidden;
}

#featured-grid .product-media {
    width: 100%;
    height: 260px;
    overflow: hidden;
}

#featured-grid .product-media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

#featured-grid .product-body {
    display: flex;
    flex-direction: column;
    flex: 1;
}

#featured-grid .product-foot {
    margin-top: auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
}

/* Tablet */
@media (max-width: 992px) {
    #featured-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

/* HP */
@media (max-width: 576px) {
    #featured-grid {
        grid-template-columns: 1fr;
    }
}

    /* Merapikan dua kartu layanan */
#services .service-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    max-width: 1050px;
    margin: 3rem auto 0 !important;
    gap: 30px;
}

/* Tampilan HP */
@media (max-width: 768px) {
    #services .service-grid {
        grid-template-columns: 1fr;
    }
}
</style>

</head>
<body>

@if(session('error'))
    <div role="alert" style="
        position: fixed;
        top: 25px;
        right: 25px;
        z-index: 99999;
        background: #fde8e8;
        color: #842029;
        border: 1px solid #f5c2c7;
        padding: 20px 25px;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        max-width: 350px;
    ">

        <strong>Pemesanan Tidak Dapat Dilanjutkan!</strong>

        <p style="margin: 8px 0;">
            {{ session('error') }}
        </p>

        <button type="button"
                onclick="this.parentElement.remove()"
                style="
                    background: #842029;
                    color: white;
                    border: none;
                    padding: 6px 15px;
                    border-radius: 8px;
                    cursor: pointer;
                ">
            Tutup
        </button>

    </div>
@endif

@if(session('success'))
    <div role="status" style="
        position: fixed;
        top: 25px;
        right: 25px;
        z-index: 99999;
        background: #f0f5ed;
        color: #52654a;
        border: 1px solid #b8c9af;
        padding: 20px 25px;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        max-width: 350px;
    ">
        <strong>✓ Pesanan Berhasil!</strong>

        <p style="margin: 8px 0;">
            {{ session('success') }}
            Terima kasih telah berbelanja di Fleurs de Nayla.
        </p>

        <button type="button"
            onclick="this.parentElement.remove()"
            style="
                background: #68795c;
                color: white;
                border: none;
                padding: 6px 15px;
                border-radius: 8px;
                cursor: pointer;
            ">
            Tutup
        </button>
    </div>
@endif

  <!-- ============================================================ NAV -->
  <header>
    <nav class="site-nav" aria-label="Primary">
      <div class="container">
        <a class="nav-brand" href="#home">Fleurs de Nayla<span class="mark">.</span></a>

        <ul class="nav-links" id="primary-menu">
          <li><a href="#shop">Koleksi</a></li>
          <li><a href="#occasions">Momen</a></li>
          <li><a href="#story">Tentang Kami</a></li>
          <li><a href="#services">Layanan</a></li>
          <li><a href="#delivery">Pengiriman</a></li>
        </ul>

        <div class="nav-actions">
          <button type="button" class="cart-pill" data-cart-open aria-label="Open shopping bag">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
            <span>Keranjang</span>
            <span class="cart-count" aria-live="polite">0</span>
          </button>
          <a href="#shop" class="btn btn-rose btn-sm d-none d-lg-inline-flex">Lihat Koleksi</a>
        {{-- Tampil hanya untuk tamu (belum login) --}}
@guest
    <a href="{{ route('login') }}" class="btn btn-outline btn-sm">
        Masuk
    </a>

    <a href="{{ route('register') }}" class="btn btn-rose btn-sm">
        Daftar
    </a>
@endguest

{{-- Tampil hanya untuk yang sudah login --}}
@auth
    @if (Auth::user()->isAdmin())
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline btn-sm">
            Admin
        </a>
    @else
        <a href="{{ route('profile.edit') }}"
    style="font-size: 14px; font-weight: 600; color: #a34861; white-space: nowrap;">
    Halo, {{ Str::before(Auth::user()->name, ' ') }}
</a>
    @endif

    <form method="POST" action="{{ route('logout') }}" class="d-inline">
        @csrf
        <button type="submit" class="btn btn-outline btn-sm">
            Keluar
        </button>
    </form>
@endauth
          <button type="button" class="nav-toggle" aria-expanded="false" aria-controls="primary-menu" aria-label="Toggle menu">
            <span></span><span></span><span></span>
          </button>
        </div>
      </div>
    </nav>
    <div class="nav-backdrop" aria-hidden="true"></div>
  </header>

  <main>
    <!-- ========================================================= HERO -->
    <section class="hero" id="home">
      <div class="container">
        <div class="hero-grid">
          <div class="hero-copy">
            <span class="eyebrow">Fleurs de Nayla Flower Studio</span>
            <h1>Bunga segar, <em>dirangkai</em> dengan sepenuh hati</h1>
            <p class="hero-lead">Setiap rangkaian Fleurs de Nayla dibuat dengan teliti untuk menghadirkan keindahan di setiap momen. Pilih bunga favoritmu dan kirimkan kebahagiaan kepada orang tersayang.</p>
            <div class="hero-cta">
              <a href="#shop" class="btn btn-rose">Lihat Rangkaian</a>
            </div>
            <div class="hero-meta">
              <div>
                <div class="num"><span data-count="14">14</span></div>
                <div class="lbl">Dedikasi merangkai</div>
              </div>
              <div>
                <div class="num"><span data-count="60" data-suffix="+">60+</span></div>
                <div class="lbl">Pilihan bunga</div>
              </div>
              <div>
                <div class="num">3&nbsp;hr</div>
                <div class="lbl">Layanan cepat</div>
              </div>
            </div>
          </div>

          <div class="hero-figure">
            <img src="{{ asset('assetsUser/img/bouquet-stock.jpg') }}" alt="Rangkaian bunga Fleurs de Nayla">
            <div class="hero-badge">
              <span class="dot" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 2s4 4 4 9a4 4 0 0 1-8 0c0-5 4-9 4-9z"/><path d="M12 22v-7"/></svg>
              </span>
              <div>
                <strong>Dirangkai dengan segar</strong>
                <span>Dipilih dan dirangkai dengan penuh perhatian</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ==================================================== OCCASIONS -->
   <section class="section bg-cream2" id="occasions">
    <div class="container">
        <div class="text-center reveal">
            <span class="eyebrow center">Pilih Berdasarkan Momen</span>
            <h2 class="section-title">Rangkaian bunga untuk setiap momen</h2>
            <p class="section-lead">
                Rayakan setiap cerita dengan rangkaian bunga yang dipilih
                sesuai suasana dan makna istimewa.
            </p>
        </div>

        <div class="occasion-grid" style="margin-top:3rem">

            <!-- ULANG TAHUN -->
            <a class="occasion-card reveal" href="#shop">
                <img src="{{ asset('assetsUser/img/occasion-birthday.jpg') }}"
                     alt="Bouquet bunga ulang tahun"
                     width="360" height="480" loading="lazy">
                <div class="oc-body">
                    <span>Mulai dari Rp50.000</span>
                    <h3>Ulang Tahun</h3>
                </div>
            </a>

            <!-- UNGKAPAN DUKA -->
            <a class="occasion-card reveal d1" href="#shop">
                <img src="{{ asset('assetsUser/img/occasion-sympathy.jpg') }}"
                     alt="Rangkaian bunga ungkapan duka"
                     width="360" height="480" loading="lazy">
                <div class="oc-body">
                    <span>Mulai dari Rp50.000</span>
                    <h3>Ungkapan Duka</h3>
                </div>
            </a>

            <!-- TANPA ALASAN KHUSUS -->
            <a class="occasion-card reveal d2" href="#shop">
                <img src="{{ asset('assetsUser/img/occasion-justbecause.jpeg') }}"
                     alt="Rangkaian bunga tanpa alasan khusus"
                     width="360" height="480" loading="lazy">
                <div class="oc-body">
                    <span>Mulai dari Rp30.000</span>
                    <h3>Tanpa Alasan Khusus</h3>
                </div>
            </a>

        </div>
    </div>
</section>

    <!-- ============================================ FEATURED BOUQUETS -->
    <section class="section" id="shop">
      <div class="container">
        <div class="text-center reveal">
          <span class="eyebrow center">Pilihan Fleurs de Nayla</span>
          <h2 class="section-title">Koleksi unggulan</h2>
          <p class="section-lead">Temukan rangkaian favorit untuk hadiah, perayaan, atau mempercantik ruang kesayanganmu.</p>
        </div>

        <div class="filter-bar reveal" data-filter-bar="#featured-grid" role="group" aria-label="Filter bouquets by occasion" style="margin-top:2.4rem">
<div class="product-grid" id="featured-grid">

    @forelse($products as $product)

        <article class="product-card reveal">

            <div class="product-media">

                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}"
                         alt="{{ $product->name }}"
                         loading="lazy">
                @else
                    <img src="{{ asset('assetsUser/img/bouquet-stock.jpg') }}"
                         alt="{{ $product->name }}"
                         loading="lazy">
                @endif

            </div>

            <div class="product-body">

                <h3>{{ $product->name }}</h3>

                <p class="note">
                    {{ $product->description ?? 'Rangkaian bunga pilihan Fleurs de Nayla.' }}
                </p>

                <div class="product-foot">

                    <span class="product-price">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </span>

                   @if($product->stock > 0)

    <button type="button"
            class="add-btn"
            data-id="{{ $product->id }}"
            data-name="{{ $product->name }}"
            data-price="{{ $product->price }}"
            data-img="{{ $product->image ? asset('storage/' . $product->image) : asset('assetsUser/img/bouquet-stock.jpg') }}">

        <span class="add-label">Tambah</span>

    </button>

@else

    <button type="button"
            class="add-btn"
            style="background: #cccccc;
                   color: #666666;
                   cursor: not-allowed;"
            disabled>

        <span class="add-label">Stok Habis</span>

    </button>

@endif
                </div>

@if($product->stock > 0)

    <small style="color: green;">
        Stok: {{ $product->stock }}
    </small>

@else

    <small style="color: red;">
        Maaf, stok produk habis!
    </small>

@endif

            </div>

        </article>

    @empty

        <p class="text-center">
            Belum ada produk bunga tersedia.
        </p>

    @endforelse

</div>
        <div class="text-center reveal" style="margin-top:3rem">
          <a href="#shop" class="btn btn-outline">Lihat Semua Koleksi</a>
        </div>
      </div>
    </section>

    <!-- ======================================================= STORY -->
    <section class="section" id="story">
      <div class="container">
        <div class="story-grid">
          <div class="story-figure reveal">
            <img src="{{ asset('assetsUser/img/story-studio.jpg') }}" alt="Florist arranging flowers on a wooden workbench inside the Fleur studio" width="560" height="672" loading="lazy">
            <div class="stamp">
              <div><b>Est.</b><span>2012</span></div>
            </div>
          </div>
          <div class="reveal d1">
            <span class="eyebrow">Tentang Fleurs de Nayla</span>
            <h2 class="section-title">Berawal dari cinta pada keindahan bunga</h2>
            <p>Fleurs de Nayla hadir dari kecintaan pada bunga dan keinginan untuk membagikan keindahannya kepada lebih banyak orang. Kami percaya setiap bunga memiliki cerita, dan setiap rangkaian dapat menjadi cara sederhana untuk menyampaikan perasaan.</p>
            <p>Dengan perhatian pada detail dan pemilihan bunga yang cermat, kami merangkai setiap pesanan agar terasa personal, berkesan, dan layak diberikan kepada orang-orang tersayang.</p>
            <div class="signature">
              Fleurs de Nayla
              <small>Florist &amp; Flower Studio</small>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ==================================================== SERVICES -->
    <section class="section bg-blush" id="services">
      <div class="container">
        <div class="text-center reveal">
          <span class="eyebrow center">Layanan Kami</span>
          <h2 class="section-title">Lebih dari sekadar rangkaian bunga</h2>
          <p class="section-lead">Kami menghadirkan rangkaian bunga untuk hadiah, acara spesial, hingga kebutuhan dekorasi.</p>
        </div>

        <div class="service-grid" style="margin-top:3rem">
          <div class="service-card reveal">
            <div class="service-icon" aria-hidden="true">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 2s3.5 3.5 3.5 7a3.5 3.5 0 0 1-7 0C8.5 5.5 12 2 12 2z"/><path d="M5 13c2 0 4 1 4 4M19 13c-2 0-4 1-4 4M12 22v-5"/></svg>
            </div>
            <h3>Pernikahan &amp; Acara</h3>
            <p>Rangkaian bunga dan dekorasi untuk hari istimewa, dirancang agar selaras dengan tema acaramu.</p>
            <a href="#delivery" class="link-arrow">Hubungi kami <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
          </div>

          <div class="service-card reveal d1">
            <div class="service-icon" aria-hidden="true">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="1" y="6" width="15" height="11" rx="1.5"/><path d="M16 9h4l3 3v5h-7z"/><circle cx="6" cy="18" r="2"/><circle cx="18" cy="18" r="2"/></svg>
            </div>
            <h3>Pengiriman Bunga</h3>
            <p>Kirimkan kejutan manis kepada orang tersayang melalui layanan pengiriman sesuai area jangkauan kami.</p>
            <a href="#shop" class="link-arrow">Pilih bunga <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================================================== GALLERY -->
 <section class="section" id="gallery" style="padding-bottom: 7rem;">
    <div class="container">

        <div class="text-center reveal">
            <span class="eyebrow center">Galeri Rangkaian</span>
            <h2 class="section-title">Momen indah Fleurs de Nayla.</h2>
            <p class="section-lead">
                Intip beberapa inspirasi rangkaian bunga dari Fleurs de Nayla.
            </p>
        </div>

        <div class="gallery-grid"
             style="display:grid;
                    grid-template-columns:repeat(auto-fit,minmax(min(100%,260px),1fr));
                    gap:24px;
                    margin-top:3rem;">

            <!-- FOTO 1 -->
            <button type="button"
                    class="gallery-item reveal"
                    data-lightbox
                    data-full="{{ asset('assetsUser/img/gallery-01.jpg') }}"
                    data-caption="Beautiful flower bouquet"
                    style="aspect-ratio:4/5; overflow:hidden;">

                <img src="{{ asset('assetsUser/img/gallery-01.jpg') }}"
                     alt="Flower bouquet"
                     loading="lazy"
                     style="width:100%; height:100%; object-fit:cover;">

                <span class="zoom" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="7"/>
                        <path d="m21 21-4-4M11 8v6M8 11h6"/>
                    </svg>
                </span>
            </button>

            <!-- FOTO 2 -->
            <button type="button"
                    class="gallery-item reveal"
                    data-lightbox
                    data-full="{{ asset('assetsUser/img/gallery-02.jpg') }}"
                    data-caption="Elegant flower arrangement"
                    style="aspect-ratio:4/5; overflow:hidden;">

                <img src="{{ asset('assetsUser/img/gallery-02.jpg') }}"
                     alt="Elegant flower arrangement"
                     loading="lazy"
                     style="width:100%; height:100%; object-fit:cover;">

                <span class="zoom" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="7"/>
                        <path d="m21 21-4-4M11 8v6M8 11h6"/>
                    </svg>
                </span>
            </button>

            <!-- FOTO 3 -->
            <button type="button"
                    class="gallery-item reveal"
                    data-lightbox
                    data-full="{{ asset('assetsUser/img/gallery-03.jpg') }}"
                    data-caption="Fresh flowers from Fleurs de Nayla"
                    style="aspect-ratio:4/5; overflow:hidden;">

                <img src="{{ asset('assetsUser/img/gallery-03.jpg') }}"
                     alt="Fresh flower arrangement"
                     loading="lazy"
                     style="width:100%; height:100%; object-fit:cover;">

                <span class="zoom" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="7"/>
                        <path d="m21 21-4-4M11 8v6M8 11h6"/>
                    </svg>
                </span>
            </button>

        </div>
    </div>
</section>

    <!-- ================================================ TESTIMONIALS -->
    <section class="section bg-cream2" id="reviews"
         style="padding-top: 15rem !important;">
      <div class="container">
        <div class="text-center reveal">
          <span class="eyebrow center">Cerita Pelanggan</span>
          <h2 class="section-title">Kesan manis dari pelanggan</h2>
        </div>

        <div class="quote-grid" style="margin-top:3rem">
          <figure class="quote-card reveal">
            <div class="stars" aria-label="Rated 5 out of 5">★★★★★</div>
            <blockquote>Rangkaiannya cantik sekali dan datang dalam kondisi segar. Detailnya rapi, benar-benar membuat hari jadi lebih spesial.</blockquote>
            <figcaption class="quote-author">
              <img src="{{ asset('assetsUser/img/customer-anna.jpg') }}" alt="Anna Whitfield" width="50" height="50" loading="lazy">
              <div><b>Anna Whitfield</b><span>Pelanggan Fleurs de Nayla</span></div>
            </figcaption>
          </figure>

          <figure class="quote-card reveal d1">
            <div class="stars" aria-label="Rated 5 out of 5">★★★★★</div>
            <blockquote>Bunga untuk acara kami dirangkai dengan sangat indah. Hasilnya elegan dan sesuai dengan konsep yang kami inginkan.</blockquote>
            <figcaption class="quote-author">
              <img src="{{ asset('assetsUser/img/customer-priya.jpg') }}" alt="Priya Nair" width="50" height="50" loading="lazy">
              <div><b>Priya Nair</b><span>Pelanggan Fleurs de Nayla</span></div>
            </figcaption>
          </figure>

          <figure class="quote-card reveal d2">
            <div class="stars" aria-label="Rated 5 out of 5">★★★★★</div>
            <blockquote>Rangkaian bunganya selalu segar dan membuat ruangan terasa lebih hidup. Pelayanannya juga sangat memperhatikan detail.</blockquote>
            <figcaption class="quote-author">
              <img src="{{ asset('assetsUser/img/customer-marcus.jpg') }}" alt="Marcus Bell" width="50" height="50" loading="lazy">
              <div><b>Marcus Bell</b><span>Pelanggan Fleurs de Nayla</span></div>
            </figcaption>
          </figure>
        </div>
      </div>
    </section>

    <!-- ==================================================== DELIVERY -->
    <section class="section" id="delivery">
      <div class="container">
        <div class="delivery-grid">
          <div class="reveal">
            <span class="eyebrow">Pengiriman</span>
            <h2 class="section-title">Bunga indah sampai ke tujuan</h2>
            <p class="section-lead">
    Kami mengemas setiap rangkaian dengan hati-hati agar tetap indah saat diterima.
    Pengiriman tersedia di wilayah Purwakarta dan sekitarnya.
    Hubungi kami untuk memastikan jangkauan dan biaya pengiriman.
</p>
            <ul class="area-list">
    <li>
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M20 6 9 17l-5-5"/>
        </svg>
        Purwakarta
    </li>

    <li>
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M20 6 9 17l-5-5"/>
        </svg>
        Wilayah sekitar Purwakarta
    </li>
</ul>
          </div>

          <div class="delivery-info reveal d1">
            <div class="row-item">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
              <div>
                <h4>Jadwal Pemesanan</h4>
                <p>Waktu pemesanan dan pengiriman dapat dikonfirmasi melalui kontak Fleurs de Nayla.</p>
              </div>
            </div>
            <div class="row-item">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
              <div>
                <h4>Area Pengiriman</h4>
                <p>Biaya pengiriman menyesuaikan jarak dan lokasi tujuan. Silakan hubungi kami untuk informasi lebih lanjut.</p>
              </div>
            </div>
            <div class="row-item">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
              <div>
                <h4>Pesanan Hadiah</h4>
                <p>Tambahkan pesan personal untuk membuat hadiah bunga terasa semakin istimewa.</p>
              </div>
            </div>
            <div class="row-item">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M3 3h18v6H3zM3 9v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V9M10 13h4"/></svg>
              <div>
                <h4>Pengambilan Pesanan</h4>
                <p>Opsi pengambilan pesanan dapat dikonfirmasi langsung dengan tim Fleurs de Nayla.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ================================================== NEWSLETTER -->
    <section class="section-sm" id="newsletter">
      <div class="container">
        <div class="newsletter reveal">
          <span class="eyebrow center" style="color:rgba(255,255,255,.85)">Tetap Terhubung</span>
          <h2>Inspirasi bunga dari Fleurs de Nayla</h2>
          <p>Dapatkan inspirasi rangkaian, informasi koleksi terbaru, dan tips merawat bunga.</p>
          <form class="news-form" data-validate novalidate>
            <label for="news-email" class="visually-hidden">Email address</label>
            <input type="email" id="news-email" name="email" placeholder="you@example.com" required autocomplete="email">
          </form>
          <p class="form-msg" role="status" aria-live="polite"></p>
        </div>
      </div>
    </section>
  </main>

  <!-- ======================================================= FOOTER -->
  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-col">
          <a href="#home" class="footer-brand">Fleurs de Nayla<span class="mark">.</span></a>
          <p>Fleurs de Nayla menghadirkan rangkaian bunga pilihan yang dirangkai dengan penuh perhatian untuk melengkapi setiap momen berharga.</p>
        </div>

        <div class="footer-col">
          <h5>Koleksi</h5>
          <ul>
            <li><a href="#shop">Semua rangkaian</a></li>
            <li><a href="#occasions">Ulang tahun</a></li>
            <li><a href="#occasions">Pernikahan</a></li>
            <li><a href="#occasions">Ungkapan duka</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h5>Fleurs de Nayla</h5>
          <ul>
            <li><a href="#story">Tentang kami</a></li>
            <li><a href="#services">Layanan</a></li>
            <li><a href="#gallery">Gallery</a></li>
            <li><a href="#delivery">Area pengiriman</a></li>
            <li><a href="#reviews">Ulasan</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h5>Hubungi Kami</h5>
          <ul class="footer-contact">
            <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg> Purwakarta, Jawa Barat </li>
            <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3-8.6A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.6a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.5-1.2a2 2 0 0 1 2.1-.4c.8.3 1.7.6 2.6.7a2 2 0 0 1 1.7 2z"/></svg> <a href="https://wa.me/6285860163899" target="_blank"
   style="color: inherit; text-decoration: none;">
    +62 858 6016 3899
</a></li>
            <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg><a href="mailto:naylasucia20@gmail.com"
   style="color: inherit; text-decoration: none;">
    naylasucia20@gmail.com
</a></li>
            <li><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg> Jam operasional: 08:00 - 16:00 </li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <span>&copy; 2026 Fleurs de Nayla. Hak cipta dilindungi.</span>
        <span><a href="#">Privasi</a> &middot; <a href="#">Ketentuan</a> &middot; <a href="#">Panduan Perawatan</a></span>
      </div>
    </div>
  </footer>

  <!-- ================================================= CART DRAWER -->
  <div class="cart-overlay" aria-hidden="true"></div>
  <aside class="cart-drawer" aria-hidden="true" aria-label="Shopping bag" role="dialog" aria-modal="true">
    <div class="cart-head">
      <h3>Keranjang Belanja</h3>
      <button type="button" class="cart-close" aria-label="Close bag">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M18 6 6 18M6 6l12 12"/></svg>
      </button>
    </div>
    <div class="cart-items"></div>
    <div class="cart-foot">
      <div class="cart-total">
        <span class="lbl">Subtotal</span>
        <span class="amt" data-cart-total>Rp 0</span>
      </div>
      <p class="cart-note">Biaya pengiriman akan dikonfirmasi saat pemesanan.</p>
      <a href="{{ route('checkout.index') }}" class="btn btn-rose btn-block">Lanjutkan Pesanan</a>
    </div>
  </aside>

  <!-- ================================================== LIGHTBOX -->
  <div class="lightbox" aria-hidden="true" role="dialog" aria-modal="true" aria-label="Image viewer">
    <button type="button" class="lb-btn lb-close" aria-label="Close image">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M18 6 6 18M6 6l12 12"/></svg>
    </button>
    <button type="button" class="lb-btn lb-prev" aria-label="Previous image">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M15 18 9 12l6-6"/></svg>
    </button>
    <button type="button" class="lb-btn lb-next" aria-label="Next image">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m9 18 6-6-6-6"/></svg>
    </button>
    <figure style="margin:0">
      <img src="" alt="">
      <figcaption></figcaption>
    </figure>
  </div>

<script src="{{ asset('assetsUser/js/vendor/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assetsUser/js/main.js') }}"></script>
</body>
</html>