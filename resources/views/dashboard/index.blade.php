
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pendaftaran - Klinik UNISA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f5f7fb;
            color: #263247;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #172b4d;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 18px;
        }

        .brand {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 40px;
            padding-left: 10px;
        }

        .brand small {
            display: block;
            font-size: 11px;
            color: #aebbd0;
            font-weight: normal;
            margin-top: 5px;
        }

        .menu-title {
            color: #9baac1;
            font-size: 11px;
            text-transform: uppercase;
            margin: 25px 10px 10px;
            letter-spacing: 1px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            margin-bottom: 7px;
            border-radius: 8px;
            color: #dce5f2;
            text-decoration: none;
            font-size: 14px;
        }

        .menu-link.active,
        .menu-link:hover {
            background: #29466f;
            color: white;
        }

        .main-content {
            margin-left: 250px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .page-title {
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .subtitle {
            color: #8490a3;
            font-size: 13px;
        }

        .profile {
            background: white;
            padding: 10px 15px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,.04);
        }

        .profile-icon {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #e8eef8;
            color: #29466f;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 22px;
            height: 100%;
            box-shadow: 0 3px 15px rgba(0,0,0,.035);
        }

        .stat-label {
            color: #8490a3;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .stat-number {
            font-size: 30px;
            font-weight: bold;
            color: #263247;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 22px;
        }

        .icon-blue {
            background: #e8efff;
            color: #4776d0;
        }

        .icon-green {
            background: #e3f7ed;
            color: #219765;
        }

        .icon-orange {
            background: #fff0df;
            color: #e58a28;
        }

        .icon-purple {
            background: #f0eaff;
            color: #8760ce;
        }

        .content-card {
            background: white;
            border-radius: 12px;
            padding: 22px;
            box-shadow: 0 3px 15px rgba(0,0,0,.035);
        }

        .content-heading {
            font-size: 17px;
            font-weight: bold;
        }

        .table {
            font-size: 13px;
            vertical-align: middle;
        }

        .table thead th {
            color: #8490a3;
            font-weight: 600;
            background: #f8f9fc;
            padding: 14px;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 14px;
        }

        .status {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            background: #e3f7ed;
            color: #219765;
        }

        .status-other {
            background: #fff0df;
            color: #d17b1f;
        }

        .empty-state {
            text-align: center;
            padding: 35px 10px;
            color: #8490a3;
        }

        .empty-state i {
            font-size: 35px;
            display: block;
            margin-bottom: 10px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
                padding: 20px 10px;
            }

            .brand {
                font-size: 0;
            }

            .brand i {
                font-size: 24px;
            }

            .brand small,
            .menu-title,
            .menu-link span {
                display: none;
            }

            .menu-link {
                justify-content: center;
            }

            .main-content {
                margin-left: 70px;
                padding: 18px;
            }

            .topbar {
                align-items: flex-start;
                gap: 15px;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            <i class="bi bi-hospital"></i> KLINIK UNISA
            <small>Sistem Informasi Manajemen Klinik</small>
        </div>

        <div class="menu-title">Menu Utama</div>

        <a href="{{ route('dashboard') }}" class="menu-link active">
            <i class="bi bi-grid"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('registration.create') }}" class="menu-link">
    <i class="bi bi-person-plus"></i>
    <span>Pendaftaran Pasien</span>
</a>

        <a href="{{ route('patients.index') }}" class="menu-link">
    <i class="bi bi-people"></i>
    <span>Data Pasien</span>
</a>

        <a href="{{ route('visits.index') }}" class="menu-link">
    <i class="bi bi-clipboard2-pulse"></i>
    <span>Data Kunjungan</span>
</a>

        <div class="menu-title">Lainnya</div>

        <a href="#" class="menu-link">
            <i class="bi bi-file-earmark-text"></i>
            <span>Laporan</span>
        </a>

        <a href="#" class="menu-link">
            <i class="bi bi-gear"></i>
            <span>Pengaturan</span>
        </a>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- HEADER -->
        <div class="topbar">

            <div>
                <div class="page-title">Dashboard Pendaftaran</div>
                <div class="subtitle">
                    Selamat datang di Sistem Informasi Manajemen Klinik UNISA.
                </div>
            </div>

            <div class="profile">
                <div class="profile-icon">
                    <i class="bi bi-person-fill"></i>
                </div>
                <div>
                    <div class="fw-bold" style="font-size:13px;">Administrator</div>
                    <div class="subtitle">Admin Sistem</div>
                </div>
            </div>

        </div>

        <!-- TANGGAL -->
        <div class="mb-4">
            <span class="subtitle">
                <i class="bi bi-calendar3 me-2"></i>
                {{ now()->translatedFormat('l, d F Y') }}
            </span>
        </div>

        <!-- STATISTIK -->
        <div class="row g-3 mb-4">

            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-label">Total Pasien</div>
                            <div class="stat-number">{{ $totalPatients }}</div>
                        </div>
                        <div class="stat-icon icon-blue">
                            <i class="bi bi-people"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-label">Kunjungan Hari Ini</div>
                            <div class="stat-number">{{ $todayVisits }}</div>
                        </div>
                        <div class="stat-icon icon-green">
                            <i class="bi bi-calendar-check"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-label">Pendaftaran Terdaftar</div>
                            <div class="stat-number">{{ $registeredVisits }}</div>
                        </div>
                        <div class="stat-icon icon-orange">
                            <i class="bi bi-person-check"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-label">Total Pemeriksaan</div>
                            <div class="stat-number">{{ $totalAssessments }}</div>
                        </div>
                        <div class="stat-icon icon-purple">
                            <i class="bi bi-clipboard2-pulse"></i>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- TABEL KUNJUNGAN TERBARU -->
        <div class="content-card">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <div class="content-heading">Kunjungan Pasien Terbaru</div>
                    <div class="subtitle mt-1">
                        Daftar lima kunjungan pasien terakhir.
                    </div>
                </div>

                <span class="badge text-bg-light">
                    <i class="bi bi-clock-history me-1"></i>
                    Terbaru
                </span>
            </div>

            <div class="table-responsive">

                <table class="table table-hover">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Tanggal Kunjungan</th>
                            <th>Nama Pasien</th>
                            <th>Tujuan Layanan</th>
                            <th>Nomor Antrean</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($latestVisits as $index => $visit)

                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    {{ $visit->visit_date ? $visit->visit_date->format('d-m-Y') : '-' }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $visit->patient->full_name ?? 'Pasien tidak ditemukan' }}
                                </td>

                                <td>
                                    {{ $visit->service_destination ?? '-' }}
                                </td>

                                <td>
                                    {{ $visit->queue_number ?? 'Belum tersedia' }}
                                </td>

                                <td>
                                    @if ($visit->registration_status === 'terdaftar')
                                        <span class="status">Terdaftar</span>
                                    @elseif ($visit->registration_status === 'diproses')
                                        <span class="status status-other">Diproses</span>
                                    @elseif ($visit->registration_status === 'selesai')
                                        <span class="status">Selesai</span>
                                    @else
                                        <span class="status status-other">Batal</span>
                                    @endif
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6">
                                    <div class="empty-state">
                                        <i class="bi bi-inbox"></i>
                                        <div class="fw-semibold">Belum ada data kunjungan</div>
                                        <small>
                                            Data kunjungan pasien akan muncul di sini setelah tersedia.
                                        </small>
                                    </div>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        <!-- FOOTER -->
        <div class="text-center mt-4 subtitle">
            Sistem Informasi Manajemen Klinik UNISA
            <br>
            &copy; {{ date('Y') }} - Kelompok 1 Modul Pendaftaran Pasien
        </div>

    </main>

</body>
</html>
