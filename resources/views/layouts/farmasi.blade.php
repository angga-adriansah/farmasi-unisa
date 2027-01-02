<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Farmasi Klinik UNISA')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --farmasi-dark: #08483d;
            --farmasi-green: #087b5b;
            --farmasi-active: #216b59;
            --farmasi-bg: #f2f6f7;
            --farmasi-text: #263b38;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--farmasi-bg);
            font-family: Arial, sans-serif;
            color: var(--farmasi-text);
        }

        /* SIDEBAR */
        .sidebar {
            width: 220px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 15px 18px;
            background: var(--farmasi-dark);
            color: white;
            display: flex;
            flex-direction: column;
            z-index: 1000;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 8px 20px;
            border-bottom: 1px solid rgba(255,255,255,.15);
        }

        .brand-icon {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #15966b;
            border: 2px solid #b7e8c8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: white;
        }

        .brand h5 {
            font-size: 15px;
            font-weight: bold;
            margin: 0;
        }

        .brand small {
            color: #b9d7ce;
            font-size: 11px;
        }

        .menu-title {
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 2px;
            color: #9bc5b9;
            margin: 25px 10px 10px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 12px;
            margin-bottom: 5px;
            border-radius: 9px;
            color: #d7e8e2;
            text-decoration: none;
            font-size: 12px;
            transition: .2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: var(--farmasi-active);
            color: white;
        }

        .sidebar a i {
            font-size: 16px;
        }

        .sidebar-footer {
            margin-top: auto;
            padding: 15px 8px 0;
            border-top: 1px solid rgba(255,255,255,.15);
        }

        .sidebar-footer .role-title {
            font-size: 9px;
            letter-spacing: 1.5px;
            color: #9bc5b9;
            font-weight: bold;
        }

        .sidebar-footer strong {
            display: block;
            margin-top: 7px;
            font-size: 13px;
        }

        .sidebar-footer small {
            color: #b9d7ce;
            font-size: 10px;
        }

        .logout-btn {
            display: block;
            margin-top: 15px;
            padding: 9px;
            text-align: center;
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 9px;
            color: white;
            text-decoration: none;
            font-size: 11px;
            background: rgba(255,255,255,.08);
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: 220px;
            min-height: 100vh;
            padding: 25px 28px;
        }

        .topbar {
            background: #fff;
            border-radius: 14px;
            padding: 15px 20px;
            margin-bottom: 20px;
            box-shadow: 0 3px 8px rgba(0,0,0,.08);
            border: 1px solid #edf0ef;
        }

        .topbar h5 {
            font-weight: bold;
            font-size: 18px;
            color: #263b38;
        }

        .topbar small {
            font-size: 11px;
        }

        .shift-badge {
            display: inline-block;
            background: #e5f7ed;
            color: #087b52;
            border-radius: 20px;
            padding: 6px 12px;
            font-size: 10px;
            font-weight: bold;
        }

        .content-box {
            background: white;
            padding: 20px;
            border-radius: 15px;
            border: 1px solid #edf0ef;
            box-shadow: 0 3px 8px rgba(0,0,0,.05);
        }

        .alert {
            border-radius: 10px;
        }

        .page-footer {
            text-align: center;
            margin-top: 20px;
            color: #81918c;
            font-size: 10px;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding: 15px;
            }

            .sidebar-footer {
                display: none;
            }

            .main-content {
                margin-left: 0;
                padding: 15px;
            }

            .topbar {
                align-items: flex-start !important;
                gap: 10px;
                flex-direction: column;
            }

            .content-box {
                padding: 14px;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon">
                <i class="bi bi-hospital"></i>
            </div>
            <div>
                <h5>Farmasi</h5>
                <small>Klinik Unisa</small>
            </div>
        </div>

        <div class="menu-title">RUANG KERJA</div>

        <a href="{{ route('farmasi.home') }}"
           class="{{ request()->routeIs('farmasi.home') ? 'active' : '' }}">
            <i class="bi bi-grid"></i>
            Dashboard Farmasi
        </a>

        <a href="{{ route('farmasi.antrean') }}"
           class="{{ request()->routeIs('farmasi.antrean') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i>
            Antrean E-Resep
        </a>

        <a href="{{ route('farmasi.peracikan') }}"
           class="{{ request()->routeIs('farmasi.peracikan') ? 'active' : '' }}">
            <i class="bi bi-capsule-pill"></i>
            Meja Racik FEFO
        </a>

        <a href="{{ route('farmasi.pemanggilan') }}"
           class="{{ request()->routeIs('farmasi.pemanggilan') ? 'active' : '' }}">
            <i class="bi bi-megaphone"></i>
            Loket Pemanggilan
        </a>

        <a href="{{ route('farmasi.verifikasi') }}"
           class="{{ request()->routeIs('farmasi.verifikasi') ? 'active' : '' }}">
            <i class="bi bi-clipboard-check"></i>
            Verifikasi & PIO
        </a>

        <div class="sidebar-footer">
            <span class="role-title">AKSES SESUAI PERAN</span>
            <strong>TTK</strong>
            <small>Prototype • Data simulasi</small>

            <a href="#" class="logout-btn">
                <i class="bi bi-box-arrow-right"></i>
                Keluar
            </a>
        </div>

    </aside>

    <main class="main-content">

        <div class="topbar d-flex justify-content-between align-items-center">

            <div>
                <h5 class="mb-1">@yield('page-title', 'Dashboard Farmasi')</h5>
                <small class="text-muted">
                    Sistem Informasi Farmasi Klinik UNISA
                </small>
            </div>

            <div class="text-end">
                <span class="fw-semibold small">
                    <i class="bi bi-person-circle"></i>
                    Petugas Farmasi
                </span>
                <br>
                <span class="shift-badge">
                    <i class="bi bi-clock"></i>
                    Shift Pagi Aktif
                </span>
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

        <div class="page-footer">
            © 2027 Sistem Informasi Farmasi Klinik UNISA
        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')

</body>
</html>
