
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Pasien - Klinik UNISA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fb;
            color: #263247;
            font-family: Arial, sans-serif;
        }

        .main-content {
            max-width: 1100px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h3 {
            font-weight: bold;
        }

        .form-card {
            background: white;
            border-radius: 14px;
            padding: 28px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .section-title {
            font-size: 16px;
            font-weight: bold;
            color: #29466f;
            margin-bottom: 20px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
        }

        .form-control,
        .form-select {
            padding: 11px 13px;
            border-color: #dce2eb;
            font-size: 14px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #4776d0;
            box-shadow: 0 0 0 3px rgba(71,118,208,.1);
        }

        .required {
            color: #dc3545;
        }

        .btn-primary {
            background: #29466f;
            border-color: #29466f;
        }

        .btn-primary:hover {
            background: #1c3457;
            border-color: #1c3457;
        }
    </style>
</head>

<body>

<div class="main-content">

    <!-- HEADER -->
    <div class="page-heading">
        <a href="{{ route('dashboard') }}" class="text-decoration-none text-secondary small">
            <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
        </a>

        <h3 class="mt-3">Pendaftaran Pasien Baru</h3>

        <p class="text-secondary small">
            Silakan lengkapi identitas pasien untuk mendaftarkan pasien baru.
        </p>
    </div>

    <!-- NOTIFIKASI BERHASIL -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- NOTIFIKASI VALIDASI -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Data belum bisa disimpan.</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- FORM -->
    <div class="form-card">

        <form action="{{ route('registration.store') }}" method="POST">

            @csrf

            <!-- IDENTITAS PASIEN -->
            <div class="section-title">
                <i class="bi bi-person-vcard me-2"></i>
                Identitas Pasien
            </div>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">
                        NIK <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="nik"
                        class="form-control"
                        value="{{ old('nik') }}"
                        maxlength="16"
                        inputmode="numeric"
                        placeholder="Masukkan 16 digit NIK"
                        required
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Nama Lengkap <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="full_name"
                        class="form-control"
                        value="{{ old('full_name') }}"
                        placeholder="Masukkan nama lengkap"
                        required
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tanggal Lahir</label>

                    <input
                        type="date"
                        name="birth_date"
                        class="form-control"
                        value="{{ old('birth_date') }}"
                        max="{{ date('Y-m-d') }}"
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label">Jenis Kelamin</label>

                    <select name="gender" class="form-select">
                        <option value="">Pilih jenis kelamin</option>
                        <option value="L" {{ old('gender') == 'L' ? 'selected' : '' }}>
                            Laki-laki
                        </option>
                        <option value="P" {{ old('gender') == 'P' ? 'selected' : '' }}>
                            Perempuan
                        </option>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label">Alamat</label>

                    <textarea
                        name="address"
                        class="form-control"
                        rows="3"
                        placeholder="Masukkan alamat lengkap"
                    >{{ old('address') }}</textarea>
                </div>

            </div>

            <hr class="my-4">

            <!-- KONTAK -->
            <div class="section-title">
                <i class="bi bi-telephone me-2"></i>
                Informasi Kontak
            </div>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Nomor Telepon</label>

                    <input
                        type="text"
                        name="phone"
                        class="form-control"
                        value="{{ old('phone') }}"
                        maxlength="20"
                        placeholder="Contoh: 081234567890"
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label">Nomor Telepon Darurat</label>

                    <input
                        type="text"
                        name="emergency_phone"
                        class="form-control"
                        value="{{ old('emergency_phone') }}"
                        maxlength="20"
                        placeholder="Nomor keluarga atau kontak darurat"
                    >
                </div>

            </div>

            <hr class="my-4">

            <!-- KATEGORI -->
            <div class="section-title">
                <i class="bi bi-card-checklist me-2"></i>
                Informasi Tambahan
            </div>

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">
                        Kategori Pasien <span class="required">*</span>
                    </label>

                    <select name="patient_category" class="form-select" required>
                        <option value="">Pilih kategori pasien</option>

                        <option value="umum" {{ old('patient_category') == 'umum' ? 'selected' : '' }}>
                            Umum
                        </option>

                        <option value="bpjs" {{ old('patient_category') == 'bpjs' ? 'selected' : '' }}>
                            BPJS
                        </option>

                        <option value="civitas" {{ old('patient_category') == 'civitas' ? 'selected' : '' }}>
                            Civitas UNISA
                        </option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Pekerjaan / Status</label>

                    <input
                        type="text"
                        name="occupation_status"
                        class="form-control"
                        value="{{ old('occupation_status') }}"
                        placeholder="Contoh: Mahasiswa, Dosen, Karyawan"
                    >
                </div>

            </div>

            <hr class="my-4">

            <!-- BUTTON -->
            <div class="d-flex justify-content-end gap-2">

                <a href="{{ route('dashboard') }}" class="btn btn-light border">
                    Batal
                </a>

                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-save me-2"></i>
                    Simpan Data Pasien
                </button>

            </div>

        </form>

    </div>

    <div class="text-center text-secondary small mt-4">
        Sistem Informasi Manajemen Klinik UNISA
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
