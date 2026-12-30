<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kunjungan - Klinik UNISA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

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

        .visit-code {
            color: #29466f;
            font-weight: bold;
            white-space: nowrap;
        }

        .status {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            background: #e3f7ed;
            color: #219765;
            white-space: nowrap;
        }

        .status-registered {
            background: #e8efff;
            color: #4776d0;
        }

        .status-processing {
            background: #fff0df;
            color: #d17b1f;
        }

        .status-cancelled {
            background: #fde8e8;
            color: #d14343;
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

            .brand { font-size: 0; }

            .brand i { font-size: 24px; }

            .brand small,
            .menu-title,
            .menu-link span {
                display: none;
            }

            .menu-link { justify-content: center; }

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

    <aside class="sidebar">

        <div class="brand">
            <i class="bi bi-hospital"></i> KLINIK UNISA
            <small>Sistem Informasi Manajemen Klinik</small>
        </div>

        <div class="menu-title">Menu Utama</div>

        <a href="{{ route('dashboard') }}" class="menu-link">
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

        <a href="{{ route('visits.index') }}" class="menu-link active">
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

    <main class="main-content">

        <div class="topbar">

            <div>
                <div class="page-title">Data Kunjungan Pasien</div>
                <div class="subtitle">
                    Daftar kunjungan pasien di Sistem Informasi Manajemen Klinik UNISA.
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

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

            <span class="subtitle">
                <i class="bi bi-calendar3 me-2"></i>
                {{ now()->translatedFormat('l, d F Y') }}
            </span>

            <a href="{{ route('visits.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i>
                Tambah Kunjungan
            </a>

        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="content-card">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                <div>
                    <div class="content-heading">Daftar Kunjungan Pasien</div>
                    <div class="subtitle mt-1">
                        Data kunjungan pasien yang telah terdaftar.
                    </div>
                </div>

                <span class="badge text-bg-light">
                    <i class="bi bi-calendar-check me-1"></i>
                    Data Kunjungan
                </span>
            </div>

            <form action="{{ route('visits.index') }}" method="GET" class="row g-2 mb-4">

                <div class="col-md-5">
                    <input
                        type="text"
                        name="search"
                        class="form-control form-control-sm"
                        placeholder="Cari nama pasien atau NIK..."
                        value="{{ $search }}"
                    >
                </div>

                <div class="col-md-3">
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua Status</option>

                        <option value="terdaftar" {{ $status == 'terdaftar' ? 'selected' : '' }}>
                            Terdaftar
                        </option>

                        <option value="diproses" {{ $status == 'diproses' ? 'selected' : '' }}>
                            Diproses
                        </option>

                        <option value="selesai" {{ $status == 'selesai' ? 'selected' : '' }}>
                            Selesai
                        </option>

                        <option value="batal" {{ $status == 'batal' ? 'selected' : '' }}>
                            Batal
                        </option>
                    </select>
                </div>

                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm flex-fill">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>

                    <a href="{{ route('visits.index') }}" class="btn btn-outline-secondary btn-sm">
                        Reset
                    </a>
                </div>

            </form>

            <div class="table-responsive">

                <table class="table table-hover">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>ID Kunjungan</th>
                            <th>Nama Pasien</th>
                            <th>Tanggal Kunjungan</th>
                            <th>Tujuan Layanan</th>
                            <th>Keluhan</th>
                            <th>Nomor Antrean</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($visits as $visit)

                            <tr>
                                <td>{{ $visits->firstItem() + $loop->index }}</td>

                                <td>
                                    <span class="visit-code">
                                        {{ $visit->id_kunjungan ?? '-' }}
                                    </span>
                                </td>

                                <td class="fw-semibold">
                                    {{ $visit->patient->full_name ?? 'Pasien tidak ditemukan' }}
                                </td>

                                <td>
                                    {{ $visit->visit_date ? $visit->visit_date->format('d-m-Y') : '-' }}
                                </td>

                                <td>
                                    {{ $visit->service_destination ?? '-' }}
                                </td>

                                <td>
                                    {{ $visit->complaint ?: '-' }}
                                </td>

                                <td>
                                    {{ $visit->queue_number ?? 'Belum tersedia' }}
                                </td>

                                <td>
                                    @if ($visit->registration_status === 'terdaftar')
                                        <span class="status status-registered">Terdaftar</span>
                                    @elseif ($visit->registration_status === 'diproses')
                                        <span class="status status-processing">Diproses</span>
                                    @elseif ($visit->registration_status === 'selesai')
                                        <span class="status">Selesai</span>
                                    @else
                                        <span class="status status-cancelled">Batal</span>
                                    @endif
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="8">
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

            <div class="mt-3">
                {{ $visits->links() }}
            </div>

        </div>

        <div class="text-center mt-4 subtitle">
            Sistem Informasi Manajemen Klinik UNISA
            <br>
            &copy; {{ date('Y') }} - Kelompok 1 Modul Pendaftaran Pasien
        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>