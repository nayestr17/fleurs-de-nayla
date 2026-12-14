<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin | Fleurs de Nayla</title>

    <meta name="description" content="Dashboard Admin Fleurs de Nayla">
    <meta name="author" content="Fleurs de Nayla">

    <link rel="icon" type="image/png" href="{{ asset('assetsAdmin/images/favicon.ico') }}">

    <link rel="stylesheet" href="{{ asset('assetsAdmin/libs/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assetsAdmin/libs/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assetsAdmin/libs/apexcharts/apexcharts.css') }}">
    <link rel="stylesheet" href="{{ asset('assetsAdmin/libs/flatpickr/flatpickr.min.css') }}">
    
    <link rel="stylesheet" href="{{ asset('assetsAdmin/css/main.css') }}">
</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar-wrapper" id="sidebar">

        <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
            <i class="bi bi-flower1"></i>
            <span>Fleurs de Nayla</span>
        </a>

        <div class="flex-grow-1 overflow-y-auto">

            <div class="sidebar-menu-section">
                <div class="sidebar-menu-title">MENU UTAMA</div>

                <ul class="sidebar-menu-list">
                    <li class="sidebar-menu-item">
                        <a href="{{ route('admin.dashboard') }}"
                            class="sidebar-menu-link active"
                            id="menu-overview"
                            title="Dashboard">

                            <i class="bi bi-grid-fill"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="sidebar-menu-section">
    <div class="sidebar-menu-title">MANAJEMEN TOKO</div>

    <ul class="sidebar-menu-list">

        <!-- KELOLA PRODUK -->
        <li class="sidebar-menu-item">
            <a href="{{ route('admin.products.index') }}"
                class="sidebar-menu-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}"
                id="menu-products">

                <i class="bi bi-flower2"></i>
                <span>Kelola Produk</span>
            </a>
        </li>

        <!-- PESANAN -->
        <li class="sidebar-menu-item">
            <a href="{{ route('admin.orders.index') }}"
                class="sidebar-menu-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"
                id="menu-orders">

                <i class="bi bi-bag-check"></i>
                <span>Pesanan</span>
            </a>
        </li>

        <!-- KATEGORI -->
        <li class="sidebar-menu-item">
            <a href="{{ route('admin.categories.index') }}"
                class="sidebar-menu-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"
                id="menu-categories">

                <i class="bi bi-tags"></i>
                <span>Kategori Bunga</span>
            </a>
        </li>

    </ul>
</div>

        </div>

        <!-- PROFILE -->
        <div class="sidebar-profile">

            <img src="{{ asset('assetsAdmin/images/admin.jpeg') }}"
                alt="Admin Fleurs de Nayla"
                class="sidebar-profile-img">

            <div class="sidebar-profile-info">
                <div class="sidebar-profile-name">Admin Fleurs de Nayla</div>
                <div class="sidebar-profile-email">admin@fleursdenayla.com</div>
            </div>

        </div>

    </div>


    <!-- MAIN CONTENT -->
    <div class="main-wrapper">

        <!-- NAVBAR -->
        <header class="navbar-custom">

            <div class="navbar-left">

                <button class="btn-desktop-toggle d-none d-xl-flex align-items-center justify-content-center me-3"
                    id="desktop-sidebar-toggle"
                    aria-label="Minimize Sidebar">

                    <i class="bi bi-chevron-bar-left"></i>
                </button>

                <button class="sidebar-toggle-btn me-2"
                    id="sidebar-toggle"
                    aria-label="Toggle Navigation">

                    <i class="bi bi-list"></i>
                </button>

                <div class="dropdown ms-2">

                    <button class="btn-quick-action dropdown-toggle"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                        id="quick-actions-dropdown">

                        <i class="bi bi-plus-lg"></i>
                        <span>Tambah Baru</span>

                    </button>

                   <ul class="dropdown-menu dropdown-menu-quick-action">

    <li class="dropdown-header">Aksi Cepat</li>

    <li>
        <a class="dropdown-item" href="{{ route('admin.products.create') }}">
            <i class="bi bi-flower2"></i> Tambah Produk
        </a>
    </li>

    <li>
        <a class="dropdown-item" href="{{ route('admin.orders.index') }}">
            <i class="bi bi-bag-plus"></i> Kelola Pesanan
        </a>
    </li>

</ul>

                </div>

            </div>

            <!-- NAVBAR ACTIONS -->
            <div class="navbar-actions">

                <button class="navbar-action-btn me-1"
                    aria-label="Toggle Fullscreen"
                    id="btn-fullscreen">

                    <i class="bi bi-arrows-fullscreen"></i>

                </button>


                <!-- NOTIFICATIONS -->
                <div class="dropdown">

                    <button class="navbar-action-btn dropdown-toggle"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                        id="btn-notifications"
                        data-bs-auto-close="outside">

                        <i class="bi bi-bell"></i>
                        <span class="navbar-action-badge"></span>

                    </button>

                    <div class="dropdown-menu dropdown-menu-end dropdown-menu-notification p-0">

                        <div class="notification-header">

                            <h6 class="notification-title">Notifikasi</h6>

                            <button class="btn-clear-all" type="button">
                                Tandai sudah dibaca
                            </button>

                        </div>

                        <div class="notification-list">

                            <a href="#" class="notification-item">

                                <div class="notification-icon bg-success text-white">
                                    <i class="bi bi-bag-check"></i>
                                </div>

                                <div class="notification-content">
                                    <p class="notification-text">
                                        Pesanan bunga baru diterima.
                                    </p>

                                    <span class="notification-time">
                                        2 menit yang lalu
                                    </span>
                                </div>

                                <span class="notification-unread-dot"></span>

                            </a>


                            <a href="#" class="notification-item">

                                <div class="notification-icon bg-primary text-white">
                                    <i class="bi bi-person-plus-fill"></i>
                                </div>

                                <div class="notification-content">
                                    <p class="notification-text">
                                        Pelanggan baru terdaftar.
                                    </p>

                                    <span class="notification-time">
                                        1 jam yang lalu
                                    </span>
                                </div>

                                <span class="notification-unread-dot"></span>

                            </a>


                            <a href="#" class="notification-item">

                                <div class="notification-icon bg-warning text-dark">
                                    <i class="bi bi-flower2"></i>
                                </div>

                                <div class="notification-content">
                                    <p class="notification-text">
                                        Stok bunga perlu diperiksa.
                                    </p>

                                    <span class="notification-time">
                                        3 jam yang lalu
                                    </span>
                                </div>

                            </a>

                        </div>

                        <a href="#" class="notification-footer">
                            Lihat Semua Notifikasi
                        </a>

                    </div>

                </div>


                <!-- PROFILE -->
                <div class="dropdown ms-2">

                    <button class="navbar-profile-btn dropdown-toggle"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                        id="profile-dropdown">

                        <img src="{{ asset('assetsAdmin/images/admin.jpeg') }}"
                            class="navbar-profile-img"
                            alt="Admin">

                        <span class="navbar-profile-name d-none d-md-inline">
                            Admin
                        </span>

                        <i class="bi bi-chevron-down navbar-profile-caret"></i>

                    </button>


                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-profile">

                        <li class="dropdown-header">
                            Selamat Datang, Admin!
                        </li>

                        <li>
                            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                <i class="bi bi-person"></i>
                                Profil Saya
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item" href="{{ route('profile.edit') }}#pengaturan">
                                <i class="bi bi-gear"></i>
                                Pengaturan
                            </a>
                        </li>

                        <li>
                            <hr class="dropdown-divider">
                        </li>

<li>
    <form method="POST" action="{{ route('logout') }}">
        @csrf

        <button type="submit" class="dropdown-item text-danger">
            <i class="bi bi-box-arrow-right"></i>
            Keluar
        </button>

    </form>
</li>

                    </ul>

                </div>

            </div>

        </header>


        <!-- PAGE HEADER -->
        <div class="page-header">

            <div>

                <h1 class="page-title">
                    Dashboard
                </h1>

                <p class="page-subtitle">
                    Selamat datang di pusat pengelolaan toko Fleurs de Nayla.
                </p>

            </div>

            <button class="btn-date-picker"
                type="button"
                id="date-picker-trigger">

                <i class="bi bi-calendar4-event"></i>

                <span id="selected-date-range">
                    Pilih Periode
                </span>

                <i class="bi bi-chevron-down ms-1"></i>

            </button>

        </div>


        <!-- DASHBOARD GRID -->
        <div class="row g-4">


            <!-- TOP STATISTICS -->
            <div class="col-12">

                <div class="row g-4">


                    <!-- WELCOME CARD -->
                    <div class="col-md-4">

                        <div class="card alert-green-card">

                            <div class="position-relative z-index-2">

                                <span class="alert-green-badge">
                                    Fleurs de Nayla
                                </span>

                                <div class="alert-green-date">
                                    FLORIST & FLOWER SHOP
                                </div>

                                <div class="alert-green-text">
                                    Hadirkan kebahagiaan melalui setiap rangkaian bunga.
                                </div>

                            </div>

                            <a href="#" class="alert-green-link z-index-2">

                                <span>Kelola Toko</span>

                                <i class="bi bi-arrow-right"></i>

                            </a>


                            <svg class="alert-green-bg-shape"
                                viewBox="0 0 100 100"
                                fill="none"
                                xmlns="http://www.w3.org/2000/svg">

                                <g transform="translate(50,50)">

                                    <rect x="-6" y="-45" width="12" height="90"
                                        rx="6" ry="6" fill="#B4F105" />

                                    <rect x="-6" y="-45" width="12" height="90"
                                        rx="6" ry="6" fill="#B4F105"
                                        transform="rotate(60)" />

                                    <rect x="-6" y="-45" width="12" height="90"
                                        rx="6" ry="6" fill="#B4F105"
                                        transform="rotate(120)" />

                                </g>

                            </svg>

                        </div>

                    </div>


                    <!-- INCOME -->
                    <div class="col-md-4">

                        <div class="card card-stat d-flex flex-column justify-content-between">

                            <div>

                                <div class="card-header">

                                    <span class="stat-label">
                                        Total Pendapatan
                                    </span>

                                    <div class="dropdown">

                                        <button class="card-more-btn"
                                            type="button"
                                            data-bs-toggle="dropdown"
                                            aria-expanded="false">

                                            <i class="bi bi-three-dots"></i>

                                        </button>

                                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-custom">

                                            <li>
                                                <a class="dropdown-item" href="#">
                                                    <i class="bi bi-arrow-repeat"></i>
                                                    Perbarui
                                                </a>
                                            </li>

                                            <li>
                                                <a class="dropdown-item" href="#">
                                                    <i class="bi bi-file-earmark-arrow-down"></i>
                                                    Unduh Laporan
                                                </a>
                                            </li>

                                        </ul>

                                    </div>

                                </div>

                              <div class="stat-value">
    Rp{{ number_format($totalPendapatan, 0, ',', '.') }}
</div>

                                <div class="trend-badge trend-up">
                                    <i class="bi bi-arrow-up-right"></i>
                                    <span>Ringkasan pendapatan toko</span>
                                </div>

                            </div>

                            <div class="sparkline-container sparkline-card-footer">
                                <div id="income-sparkline"></div>
                            </div>

                        </div>

                    </div>


                    <!-- ORDERS -->
                    <div class="col-md-4">

                        <div class="card card-stat d-flex flex-column justify-content-between">

                            <div>

                                <div class="card-header">

                                    <span class="stat-label">
                                        Total Pesanan
                                    </span>

                                    <div class="dropdown">

                                        <button class="card-more-btn"
                                            type="button"
                                            data-bs-toggle="dropdown"
                                            aria-expanded="false">

                                            <i class="bi bi-three-dots"></i>

                                        </button>

                                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-custom">

                                            <li>
                                                <a class="dropdown-item" href="#">
                                                    <i class="bi bi-arrow-repeat"></i>
                                                    Perbarui
                                                </a>
                                            </li>

                                        </ul>

                                    </div>

                                </div>

                              <div class="stat-value">
    {{ $totalPesanan }}
</div>

                                <div class="trend-badge trend-up">

                                    <i class="bi bi-bag-check"></i>

                                    <span>Pesanan pelanggan</span>

                                </div>

                            </div>

                            <div class="sparkline-container sparkline-card-footer">
                                <div id="return-sparkline"></div>
                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <!-- LEFT AREA -->
            <div class="col-xl-9 col-lg-8">

                <div class="row g-4">


                    <!-- REVENUE CHART -->
                    <div class="col-12">

                        <div class="card mb-0">

                            <div class="card-header mb-2">

                                <h2 class="card-title">
                                    Grafik Penjualan
                                </h2>

                                <div class="d-flex gap-3 align-items-center">

                                    <div class="chart-legend-item">

                                        <span class="legend-dot" style="background-color: #8F6672;"></span>

                                        <span class="chart-legend-label">
                                            Pendapatan
                                        </span>

                                    </div>

                                </div>

                            </div>


                            <div class="d-flex align-items-baseline gap-2 mb-3">

                                <span class="stat-value-amount">
    Rp{{ number_format($totalPendapatan, 0, ',', '.') }}
</span>

                                <span class="trend-badge trend-up fs-xs">
                                    Ringkasan penjualan
                                </span>

                            </div>

                            <div id="revenue-chart"></div>

                        </div>

                    </div>


                   <!-- RECENT ORDERS -->
<div class="col-md-7 d-flex flex-column">

    <div class="card h-100 flex-grow-1">

        <div class="card-header">

            <h2 class="card-title">
                Pesanan Terbaru
            </h2>

            <div class="dropdown">

                <button class="card-more-btn"
                    type="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false">

                    <i class="bi bi-three-dots"></i>

                </button>

                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-custom">

                    <li>
                        <a class="dropdown-item"
                            href="{{ route('admin.orders.index') }}">

                            <i class="bi bi-bag-check"></i>
                            Lihat Semua Pesanan

                        </a>
                    </li>

                </ul>

            </div>

        </div>

        <div class="transaction-list">

            @forelse($pesananTerbaru as $pesanan)

                <div class="transaction-item">

                    <div class="transaction-icon bg-forest-light text-lime">
                        <i class="bi bi-flower2"></i>
                    </div>

                    <div class="transaction-info">

                        <div class="transaction-name">
                            {{ $pesanan->customer_name }}
                        </div>

                        <div class="transaction-date">
                            {{ $pesanan->created_at->format('d/m/Y H:i') }}
                            - {{ ucfirst($pesanan->status) }}
                        </div>

                    </div>

                    <div class="transaction-amount text-main">
                        Rp{{ number_format($pesanan->total, 0, ',', '.') }}
                    </div>

                </div>

            @empty

                <div class="transaction-item">

                    <div class="transaction-icon bg-forest-light text-lime">
                        <i class="bi bi-flower2"></i>
                    </div>

                    <div class="transaction-info">

                        <div class="transaction-name">
                            Belum Ada Pesanan
                        </div>

                        <div class="transaction-date">
                            Pesanan pelanggan akan ditampilkan di sini.
                        </div>

                    </div>

                    <div class="transaction-amount text-main">
                        -
                    </div>

                </div>

            @endforelse

        </div>

    </div>

</div>


                    <!-- PRODUCT OVERVIEW -->
                    <div class="col-md-5 d-flex flex-column">

                        <div class="card h-100 flex-grow-1">

                            <div class="card-header">

                                <h2 class="card-title">
                                    Ringkasan Produk
                                </h2>

                                <div class="dropdown">

                                    <button class="card-more-btn"
                                        type="button"
                                        data-bs-toggle="dropdown"
                                        aria-expanded="false">

                                        <i class="bi bi-three-dots"></i>

                                    </button>

                                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-custom">

                                        <li>
                                            <a class="dropdown-item" href="#">
                                                <i class="bi bi-plus-lg"></i>
                                                Tambah Produk
                                            </a>
                                        </li>

                                        <li>
                                            <a class="dropdown-item" href="#">
                                                <i class="bi bi-gear"></i>
                                                Kelola Produk
                                            </a>
                                        </li>

                                    </ul>

                                </div>

                            </div>


                            <div class="progress-container">

                                <div class="progress-label-row">

                                    <span class="progress-label">
                                        Total Produk
                                    </span>

                                    <span class="progress-value">{{ $totalProduk }}</span>

                                </div>

                     <div class="progress"
    role="progressbar"
    aria-valuenow="{{ $persentaseTotalProduk }}"
    aria-valuemin="0"
    aria-valuemax="100">

    <div class="progress-bar bg-lime-accent"
        style="width: {{ $persentaseTotalProduk }}%">
    </div>

</div>

                            </div>


                            <div class="progress-container">

                                <div class="progress-label-row">

                                    <span class="progress-label">
                                        Produk Tersedia
                                    </span>

                                    <span class="progress-value">
    {{ $produkTersedia }}
</span>

                                </div>

                                <div class="progress"
    role="progressbar"
    aria-valuenow="{{ $persentaseProdukTersedia }}"
    aria-valuemin="0"
    aria-valuemax="100">

    <div class="progress-bar bg-lime-accent"
        style="width: {{ $persentaseProdukTersedia }}%">
    </div>

</div>

                            </div>


                            <div class="progress-container">

                                <div class="progress-label-row">

                                    <span class="progress-label">
                                        Produk Terjual
                                    </span>

                                    <span class="progress-value">
                                        {{ $produkTerjual }}
                                    </span>

                                </div>

                                <div class="progress"
    role="progressbar"
    aria-valuenow="{{ $persentaseProdukTerjual }}"
    aria-valuemin="0"
    aria-valuemax="100">

    <div class="progress-bar bg-lime-accent"
        style="width: {{ $persentaseProdukTerjual }}%">
    </div>

</div>

                            </div>


                            <div class="progress-container">

                                <div class="progress-label-row">

                                    <span class="progress-label">
                                        Stok Menipis
                                    </span>

                                    <span class="progress-value">
                                        {{ $stokMenipis }}
                                    </span>

                                </div>

                                <div class="progress"
    role="progressbar"
    aria-valuenow="{{ $persentaseStokMenipis }}"
    aria-valuemin="0"
    aria-valuemax="100">

    <div class="progress-bar bg-brand-orange"
        style="width: {{ $persentaseStokMenipis }}%">
    </div>

</div>

                            </div>


                        </div>

                    </div>

                </div>

            </div>

<!-- RIGHT PANEL -->
<div class="col-xl-3 col-lg-4">

    <div class="right-panel-wrapper d-flex flex-column gap-4 h-100">

        <!-- STATISTIK PESANAN -->
        <div class="card flex-grow-1 d-flex flex-column justify-content-between mb-0">

            <div class="card-header mb-1">

                <h2 class="card-title">
                    Status Pesanan
                </h2>

            </div>

            <!-- Grafik Status Pesanan -->
            <div id="views-chart"></div>

        </div>


        <!-- BANNER PROMOSI -->
        <div class="promo-banner-card">

            <svg class="promo-banner-bg-shape"
                viewBox="0 0 100 100"
                fill="none"
                xmlns="http://www.w3.org/2000/svg">

                <g transform="translate(50,50)">

                    <rect x="-6" y="-45" width="12" height="90"
                        rx="6" ry="6" fill="#B4F105" />

                    <rect x="-6" y="-45" width="12" height="90"
                        rx="6" ry="6" fill="#B4F105"
                        transform="rotate(60)" />

                    <rect x="-6" y="-45" width="12" height="90"
                        rx="6" ry="6" fill="#B4F105"
                        transform="rotate(120)" />

                </g>

            </svg>

            <h3 class="promo-title">
                Bunga indah, kebahagiaan tanpa batas.
            </h3>

            <p class="promo-desc">
                Kelola produk dan pesanan Fleurs de Nayla dengan mudah.
            </p>

            <a href="{{ route('admin.products.index') }}" class="btn-promo">
                Kelola Produk
            </a>

        </div>

    </div>

</div>

        <!-- FOOTER -->
        <footer class="footer-custom">

            <div class="footer-left">

                <span class="footer-logo">
                    <i class="bi bi-flower1"></i>
                    Fleurs de Nayla
                </span>

                <span class="footer-separator">|</span>

                <span class="footer-copy">
                    &copy; 2026 Fleurs de Nayla.
                    All rights reserved.
                </span>

            </div>


            <div class="footer-right">

                <ul class="footer-links">

                    <li>
                        <a href="#" class="footer-link">
                            Dashboard
                        </a>
                    </li>

                    <li>
                        <a href="#" class="footer-link">
                            Produk
                        </a>
                    </li>

                    <li>
                        <a href="#" class="footer-link">
                            Pesanan
                        </a>
                    </li>

                    <li>
                        <a href="#" class="footer-link">
                            Bantuan
                        </a>
                    </li>

                </ul>

            </div>

        </footer>

    </div>


    <!-- JAVASCRIPT -->
    <script src="{{ asset('assetsAdmin/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <script src="{{ asset('assetsAdmin/libs/apexcharts/apexcharts.min.js') }}"></script>

    <script src="{{ asset('assetsAdmin/libs/flatpickr/flatpickr.min.js') }}"></script>
<script>
    window.dashboardData = {
        pendapatanBulanan: @json($pendapatanBulanan),
        pesananBulanan: @json($pesananBulanan),
        labelStatusPesanan: @json($labelStatusPesanan),
        jumlahPesananPerStatus: @json($jumlahPesananPerStatus),
        tahunGrafik: @json($tahunGrafik)
    };
</script>
    <script src="{{ asset('assetsAdmin/js/dashboard.js') }}"></script>

</body>

</html>