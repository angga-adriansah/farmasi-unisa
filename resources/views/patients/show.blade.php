
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pasien - Klinik UNISA</title>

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

        .content-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 3px 15px rgba(0,0,0,.035);
        }

        .section-title {
            font-size: 17px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .info-box {
            background: #f8f9fc;
            border-radius: 9px;
            padding: 15px;
            height: 100%;
        }

        .info-label {
            color: #8490a3;
            font-size: 12px;
            margin-bottom: 7px;
        }

        .info-value {
            font-size: 14px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .patient-icon {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            background: #e8efff;
            color: #4776d0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 27px;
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

        <a href="{{ route('dashboard') }}" class="menu-link">
            <i class="bi bi-grid"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('registration.create') }}" class="menu-link">
            <i class="bi bi-person-plus"></i>
            <span>Pendaftaran Pasien</span>
        </a>

        <a href="{{ route('patients.index') }}" class="menu-link active">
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

        <div class="topbar">
            <div>
                <div class="page-title">Detail Pasien</div>
                <div class="subtitle">
                    Informasi lengkap data pasien Klinik UNISA.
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

        <!-- TOMBOL KEMBALI -->
        <div class="mb-3">
            <a href="{{ route('patients.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali ke Data Pasien
            </a>
        </div>

        <!-- IDENTITAS PASIEN -->
        <div class="content-card mb-4">

            <div class="d-flex align-items-center gap-3">
                <div class="patient-icon">
                    <i class="bi bi-person-fill"></i>
                </div>

                <div>
                    <h4 class="fw-bold mb-1">{{ $patient->full_name }}</h4>
                    <div class="subtitle">
                        Nomor Rekam Medis:
                        {{ $patient->medical_record_no ?? 'Belum tersedia' }}
                    </div>
                </div>
            </div>

        </div>

        <!-- INFORMASI PRIBADI -->
        <div class="content-card">

            <div class="section-title">
                <i class="bi bi-person-vcard me-2"></i>
                Informasi Pribadi
            </div>

            <div class="row g-3">

                <div class="col-md-6">
                    <div class="info-box">
                        <div class="info-label">NIK</div>
                        <div class="info-value">{{ $patient->nik ?? '-' }}</div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box">
                        <div class="info-label">Nama Lengkap</div>
                        <div class="info-value">{{ $patient->full_name }}</div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box">
                        <div class="info-label">Tanggal Lahir</div>
                        <div class="info-value">
                            {{ $patient->birth_date ? $patient->birth_date->format('d-m-Y') : '-' }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box">
                        <div class="info-label">Jenis Kelamin</div>
                        <div class="info-value">
                            @if($patient->gender == 'L')
                                Laki-laki
                            @elseif($patient->gender == 'P')
                                Perempuan
                            @else
                                -
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box">
                        <div class="info-label">Nomor Telepon</div>
                        <div class="info-value">{{ $patient->phone ?? '-' }}</div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box">
                        <div class="info-label">Nomor Telepon Darurat</div>
                        <div class="info-value">{{ $patient->emergency_phone ?? '-' }}</div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box">
                        <div class="info-label">Kategori Pasien</div>
                        <div class="info-value text-uppercase">
                            {{ $patient->patient_category ?? '-' }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box">
                        <div class="info-label">Status Pekerjaan</div>
                        <div class="info-value">
                            {{ $patient->occupation_status ?? '-' }}
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="info-box">
                        <div class="info-label">Alamat</div>
                        <div class="info-value">{{ $patient->address ?? '-' }}</div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-box">
                        <div class="info-label">Tanggal Terdaftar</div>
                        <div class="info-value">
                            {{ $patient->created_at ? $patient->created_at->format('d-m-Y H:i') : '-' }}
                        </div>
                    </div>
                </div>

            </div>

        </div>

        <div class="text-center mt-4 subtitle">
            Sistem Informasi Manajemen Klinik UNISA
            <br>
            &copy; {{ date('Y') }} - Kelompok 1 Modul Pendaftaran Pasien
        </div>

    </main>

</body>
</html>
