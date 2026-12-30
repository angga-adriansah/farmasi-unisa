
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kunjungan - Klinik UNISA</title>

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

        .sidebar h5 {
            font-weight: bold;
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            color: #d7deea;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 7px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #29446e;
            color: white;
        }

        .main-content {
            margin-left: 250px;
            padding: 35px;
        }

        .content-card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,.04);
            max-width: 900px;
        }

        .form-label {
            font-weight: 600;
            color: #344054;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .main-content {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<div class="sidebar">
    <h5><i class="bi bi-hospital"></i> Klinik UNISA</h5>

    <a href="{{ route('dashboard') }}">
        <i class="bi bi-grid me-2"></i> Dashboard
    </a>

    <a href="{{ route('registration.create') }}">
        <i class="bi bi-person-plus me-2"></i> Pendaftaran Pasien
    </a>

    <a href="{{ route('patients.index') }}">
        <i class="bi bi-people me-2"></i> Data Pasien
    </a>

    <a href="{{ route('visits.index') }}" class="active">
        <i class="bi bi-calendar-check me-2"></i> Data Kunjungan
    </a>

    <a href="#">
        <i class="bi bi-file-earmark-text me-2"></i> Laporan
    </a>

    <a href="#">
        <i class="bi bi-gear me-2"></i> Pengaturan
    </a>
</div>

<div class="main-content">

    <div class="mb-4">
        <h3 class="fw-bold mb-1">Tambah Kunjungan Pasien</h3>
        <p class="text-muted mb-0">
            Isi formulir berikut untuk mencatat kunjungan pasien.
        </p>
    </div>

    <div class="content-card">

        <form action="{{ route('visits.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="patient_id" class="form-label">
                    Pilih Pasien <span class="text-danger">*</span>
                </label>

                <select
                    name="patient_id"
                    id="patient_id"
                    class="form-select @error('patient_id') is-invalid @enderror"
                    required
                >
                    <option value="">-- Pilih Pasien --</option>

                    @foreach($patients as $patient)
                        <option
                            value="{{ $patient->id }}"
                            {{ old('patient_id') == $patient->id ? 'selected' : '' }}
                        >
                            {{ $patient->full_name }}
                            (NIK: {{ $patient->nik ?? '-' }})
                        </option>
                    @endforeach
                </select>

                @error('patient_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                @if($patients->isEmpty())
                    <div class="alert alert-warning mt-2 mb-0">
                        Belum ada data pasien.
                        <a href="{{ route('registration.create') }}">
                            Daftarkan pasien terlebih dahulu.
                        </a>
                    </div>
                @endif
            </div>

            <div class="mb-3">
                <label for="visit_date" class="form-label">
                    Tanggal Kunjungan <span class="text-danger">*</span>
                </label>

                <input
                    type="date"
                    name="visit_date"
                    id="visit_date"
                    class="form-control @error('visit_date') is-invalid @enderror"
                    value="{{ old('visit_date', date('Y-m-d')) }}"
                    required
                >

                @error('visit_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="service_destination" class="form-label">
                    Tujuan Layanan <span class="text-danger">*</span>
                </label>

                <input
                    type="text"
                    name="service_destination"
                    id="service_destination"
                    class="form-control @error('service_destination') is-invalid @enderror"
                    placeholder="Contoh: Pemeriksaan Umum"
                    value="{{ old('service_destination') }}"
                    required
                >

                @error('service_destination')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="complaint" class="form-label">
                    Keluhan Pasien
                </label>

                <textarea
                    name="complaint"
                    id="complaint"
                    rows="4"
                    class="form-control @error('complaint') is-invalid @enderror"
                    placeholder="Tuliskan keluhan yang disampaikan pasien..."
                >{{ old('complaint') }}</textarea>

                @error('complaint')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="alert alert-info">
                <i class="bi bi-info-circle me-1"></i>
                Nomor antrean akan diisi melalui integrasi dengan modul antrean.
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('visits.index') }}" class="btn btn-outline-secondary">
                    Batal
                </a>

                <button
                    type="submit"
                    class="btn btn-primary"
                    {{ $patients->isEmpty() ? 'disabled' : '' }}
                >
                    <i class="bi bi-save me-1"></i> Simpan Kunjungan
                </button>
            </div>

        </form>

    </div>
</div>

</body>
</html>
