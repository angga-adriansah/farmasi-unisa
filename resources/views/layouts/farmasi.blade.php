
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Farmasi Klinik UNISA')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fb;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #172b4d;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 15px;
            color: white;
        }

        .sidebar h4 {
            font-size: 21px;
            margin-bottom: 5px;
        }

        .sidebar p {
            font-size: 13px;
            color: #b8c7df;
        }

        .sidebar a {
            display: block;
            color: #dce5f2;
            text-decoration: none;
            padding: 12px 15px;
            margin-bottom: 7px;
            border-radius: 7px;
            font-size: 14px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #29466f;
            color: white;
        }

        .sidebar a i {
            margin-right: 10px;
        }

        .main-content {
            margin-left: 250px;
            padding: 25px;
        }

        .topbar {
            background: white;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }

        .content-box {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }

        .menu-title {
            font-size: 11px;
            color: #91a4c1;
            margin: 25px 0 10px 15px;
            text-transform: uppercase;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                min-height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
                padding: 15px;
            }
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <h4><i class="bi bi-capsule"></i> Farmasi UNISA</h4>
        <p>Sistem Informasi Klinik</p>

        <hr>

        <div class="menu-title">Menu Utama</div>

        <a href="{{ route('farmasi.home') }}"
           class="{{ request()->routeIs('farmasi.home') ? 'active' : '' }}">
            <i class="bi bi-grid"></i> Dashboard
        </a>

        <a href="{{ route('farmasi.antrean') }}"
           class="{{ request()->routeIs('farmasi.antrean') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i> Antrean E-Resep
        </a>

        <a href="{{ route('farmasi.peracikan') }}"
           class="{{ request()->routeIs('farmasi.peracikan') ? 'active' : '' }}">
            <i class="bi bi-capsule-pill"></i> Peracikan Obat
        </a>

        <div class="menu-title">Pelayanan Pasien</div>

        <a href="{{ route('farmasi.pemanggilan') }}"
           class="{{ request()->routeIs('farmasi.pemanggilan') ? 'active' : '' }}">
            <i class="bi bi-megaphone"></i> Pemanggilan Pasien
        </a>

        <a href="{{ route('farmasi.verifikasi') }}"
           class="{{ request()->routeIs('farmasi.verifikasi') ? 'active' : '' }}">
            <i class="bi bi-clipboard-check"></i> Verifikasi & Penyerahan
        </a>
    </div>

    <div class="main-content">

        <div class="topbar d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-1">@yield('page-title', 'Dashboard Farmasi')</h5>
                <small class="text-muted">Halaman Operasional Farmasi</small>
            </div>

            <div class="text-end">
                <span class="fw-semibold">
                    <i class="bi bi-person-circle"></i> Petugas Farmasi
                </span>
                <br>
                <small class="text-muted">Shift Petugas</small>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="content-box">
            @yield('content')
        </div>

        <div class="text-center mt-4 text-muted">
            <small>© 2027 Sistem Informasi Klinik UNISA</small>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')

</body>
</html>
