@extends('layouts.farmasi')

@section('title', 'Verifikasi dan Penyerahan')
@section('page-title', 'Verifikasi dan Penyerahan')

@section('content')

<style>
    .verifikasi-page { color:#263b36; }
    .verifikasi-heading { margin-bottom:24px; }
    .verifikasi-heading h3 { font-weight:700; }
    .verifikasi-card {
        border:1px solid #e6eeea;
        border-radius:14px;
        box-shadow:0 3px 12px rgba(20,60,48,.05);
    }
    .section-title {
        font-size:16px;
        font-weight:700;
        color:#263b36;
    }
    .info-label {
        color:#82908a;
        font-size:12px;
        margin-bottom:4px;
    }
    .info-value {
        font-weight:600;
        font-size:14px;
    }
    .patient-avatar {
        width:48px;
        height:48px;
        display:flex;
        align-items:center;
        justify-content:center;
        border-radius:13px;
        background:#e5f7ed;
        color:#14784f;
        font-size:22px;
    }
    .status-pill {
        padding:6px 11px;
        border-radius:20px;
        font-size:11px;
        font-weight:600;
    }
    .status-ready { background:#e5f7ed; color:#14784f; }
    .status-warning { background:#fff3d9; color:#946500; }
    .check-item {
        padding:13px 14px;
        border:1px solid #e8efeb;
        border-radius:9px;
        margin-bottom:10px;
        background:#fff;
    }
    .check-item .form-check-input {
        width:17px;
        height:17px;
        cursor:pointer;
    }
    .check-item .form-check-label {
        font-size:13px;
        cursor:pointer;
    }
    .form-control {
        border-color:#dce7e1;
        border-radius:8px;
        font-size:13px;
    }
    .form-control:focus {
        border-color:#65a78e;
        box-shadow:0 0 0 .2rem rgba(13,114,91,.1);
    }
    .info-box {
        background:#edf6f2;
        color:#245c49;
        border:1px solid #d7e9df;
        border-radius:9px;
        padding:13px 15px;
        font-size:13px;
    }
    .signature-box {
        min-height:145px;
        border:1px dashed #aebdb4;
        border-radius:10px;
        background:#f8faf9;
        display:flex;
        align-items:center;
        justify-content:center;
        text-align:center;
        padding:20px;
    }
    .btn-finish {
        background:#0d725b;
        border:0;
        color:#fff;
        padding:10px 18px;
        border-radius:8px;
    }
    .btn-finish:hover { background:#095a48; color:#fff; }
    .btn-finish:disabled {
        background:#aebbb5;
        cursor:not-allowed;
    }
    .btn-repair {
        background:#fff3d9;
        color:#946500;
        border:1px solid #f1dfb4;
        padding:9px 15px;
        border-radius:8px;
    }
    .btn-repair:hover { background:#fbe9bd; }
    .progress-track {
        height:7px;
        background:#edf1ef;
        border-radius:10px;
        overflow:hidden;
    }
    .progress-fill {
        height:100%;
        width:0;
        background:#168153;
        transition:width .2s ease;
    }
    .progress-text {
        color:#718078;
        font-size:12px;
    }
</style>

<div class="container-fluid verifikasi-page">

    <div class="verifikasi-heading">
        <h3>Verifikasi & Penyerahan Obat</h3>
        <p class="text-muted mb-0">
            Pemeriksaan akhir, edukasi, dan konfirmasi sebelum obat diserahkan kepada pasien.
        </p>
    </div>

    <div class="row g-3">

        {{-- Identitas pasien --}}
        <div class="col-lg-5">
            <div class="card verifikasi-card h-100">
                <div class="card-body p-4">

                    <h5 class="section-title mb-4">
                        <i class="bi bi-person-vcard text-success me-2"></i>
                        Identitas Pasien
                    </h5>

                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="patient-avatar">
                            <i class="bi bi-person"></i>
                        </div>
                        <div>
                            <div class="fw-bold">Siti Aminah</div>
                            <small class="text-muted">Pasien Farmasi</small>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-6">
                            <div class="info-label">Nomor E-Resep</div>
                            <div class="info-value">RSP-002</div>
                        </div>
                        <div class="col-6">
                            <div class="info-label">Nomor Antrean</div>
                            <div class="info-value">001</div>
                        </div>
                        <div class="col-12">
                            <div class="info-label">Tanggal Resep</div>
                            <div class="info-value">02 Januari 2027</div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted small">Status pelayanan</span>
                        <span class="status-pill status-ready">
                            <i class="bi bi-check-circle me-1"></i>
                            Siap Diverifikasi
                        </span>
                    </div>

                </div>
            </div>
        </div>

        {{-- Checklist verifikasi --}}
        <div class="col-lg-7">
            <div class="card verifikasi-card h-100">
                <div class="card-body p-4">

                    <h5 class="section-title mb-3">
                        <i class="bi bi-clipboard2-check text-success me-2"></i>
                        Checklist Verifikasi
                    </h5>

                    <p class="text-muted small mb-3">
                        Pastikan seluruh poin pemeriksaan telah sesuai sebelum penyerahan.
                    </p>

                    <div class="check-item form-check">
                        <input class="form-check-input checklist"
                            type="checkbox" id="identitas">
                        <label class="form-check-label ms-2" for="identitas">
                            Identitas pasien sudah sesuai.
                        </label>
                    </div>

                    <div class="check-item form-check">
                        <input class="form-check-input checklist"
                            type="checkbox" id="obat">
                        <label class="form-check-label ms-2" for="obat">
                            Nama dan jenis obat sudah sesuai resep.
                        </label>
                    </div>

                    <div class="check-item form-check">
                        <input class="form-check-input checklist"
                            type="checkbox" id="jumlah">
                        <label class="form-check-label ms-2" for="jumlah">
                            Jumlah dan aturan pakai obat sudah sesuai.
                        </label>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-4 mb-2">
                        <span class="progress-text">Progres verifikasi</span>
                        <strong class="progress-text" id="progressAngka">0/3</strong>
                    </div>

                    <div class="progress-track mb-3">
                        <div class="progress-fill" id="progressVerifikasi"></div>
                    </div>

                    <div id="statusVerifikasi" class="alert alert-warning mb-0 small">
                        Checklist belum lengkap.
                    </div>

                </div>
            </div>
        </div>

        {{-- Perbaikan racikan --}}
        <div class="col-12">
            <div class="card verifikasi-card">
                <div class="card-body p-4">

                    <h5 class="section-title mb-3">
                        <i class="bi bi-arrow-repeat text-success me-2"></i>
                        Perbaikan Racikan
                    </h5>

                    <div class="info-box mb-3">
                        <i class="bi bi-info-circle-fill me-1"></i>
                        Jika ditemukan ketidaksesuaian, penyerahan harus ditunda
                        sampai racikan diperbaiki dan diperiksa kembali.
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input"
                            type="checkbox" id="perluPerbaikan">
                        <label class="form-check-label ms-2" for="perluPerbaikan">
                            Terdapat ketidaksesuaian dan racikan perlu diperbaiki.
                        </label>
                    </div>

                    <div id="formPerbaikan" style="display:none;">
                        <label class="form-label small fw-semibold">
                            Alasan perbaikan
                        </label>

                        <textarea class="form-control"
                            id="alasanPerbaikan"
                            rows="3"
                            placeholder="Tuliskan alasan perbaikan racikan..."></textarea>

                        <button type="button"
                            class="btn-repair mt-3"
                            id="tombolPerbaikan">
                            <i class="bi bi-arrow-repeat me-1"></i>
                            Ajukan Perbaikan Racikan
                        </button>
                    </div>

                    <div id="pesanPerbaikan" class="mt-3"></div>

                </div>
            </div>
        </div>

        {{-- PIO --}}
        <div class="col-12">
            <div class="card verifikasi-card">
                <div class="card-body p-4">

                    <h5 class="section-title mb-3">
                        <i class="bi bi-chat-square-text text-success me-2"></i>
                        Pemberian Informasi Obat (PIO)
                    </h5>

                    <div class="info-box mb-3">
                        <i class="bi bi-info-circle-fill me-1"></i>
                        Catat informasi yang telah disampaikan petugas kepada pasien.
                    </div>

                    <label class="form-label small fw-semibold">
                        Catatan edukasi kepada pasien
                    </label>

                    <textarea class="form-control"
                        id="catatanPIO"
                        rows="4"
                        placeholder="Tuliskan informasi dosis, aturan pakai, dan hal yang perlu diperhatikan pasien..."></textarea>

                    <small class="text-muted mt-2 d-block">
                        Catatan ini merupakan simulasi dokumentasi edukasi obat.
                    </small>

                </div>
            </div>
        </div>

        {{-- Tanda tangan --}}
        <div class="col-12">
            <div class="card verifikasi-card">
                <div class="card-body p-4">

                    <h5 class="section-title mb-3">
                        <i class="bi bi-pen text-success me-2"></i>
                        Tanda Tangan Penerima
                    </h5>

                    <div class="signature-box">
                        <div>
                            <i class="bi bi-pen fs-2 text-secondary"></i>
                            <p class="text-muted small mt-2 mb-1">
                                Area tanda tangan pasien
                            </p>
                            <small class="text-muted">
                                Integrasi tanda tangan digital oleh anggota 4.
                            </small>
                        </div>
                    </div>

                    <div class="form-check mt-3">
                        <input class="form-check-input"
                            type="checkbox" id="tandaTangan">
                        <label class="form-check-label ms-2" for="tandaTangan">
                            Tanda tangan penerima sudah tersedia.
                        </label>
                    </div>

                    <div id="pesanPenyerahan" class="mt-3"></div>

                    <button type="button"
                        id="tombolSelesai"
                        class="btn-finish mt-3"
                        disabled>
                        <i class="bi bi-check-circle me-1"></i>
                        Selesaikan Penyerahan
                    </button>

                    <small class="text-muted d-block mt-2">
                        Tombol aktif setelah checklist lengkap, tanda tangan tersedia,
                        dan tidak ada perbaikan yang tertunda.
                    </small>

                </div>
            </div>
        </div>

    </div>

</div>

@endsection

@section('scripts')
<script>
    const checklist = document.querySelectorAll('.checklist');
    const statusVerifikasi = document.getElementById('statusVerifikasi');
    const tombolSelesai = document.getElementById('tombolSelesai');

    const perluPerbaikan = document.getElementById('perluPerbaikan');
    const formPerbaikan = document.getElementById('formPerbaikan');
    const alasanPerbaikan = document.getElementById('alasanPerbaikan');

    const tandaTangan = document.getElementById('tandaTangan');
    const pesanPenyerahan = document.getElementById('pesanPenyerahan');

    let perbaikanDiajukan = false;
    let penyerahanSelesai = false;

    function periksaVerifikasi() {
        const jumlahCentang = Array.from(checklist)
            .filter(item => item.checked).length;

        const semuaDicentang = jumlahCentang === checklist.length;

        document.getElementById('progressAngka').textContent =
            jumlahCentang + '/' + checklist.length;

        document.getElementById('progressVerifikasi').style.width =
            (jumlahCentang / checklist.length * 100) + '%';

        if (semuaDicentang) {
            statusVerifikasi.className = 'alert alert-success mb-0 small';
            statusVerifikasi.textContent =
                'Semua checklist verifikasi sudah lengkap.';
        } else {
            statusVerifikasi.className = 'alert alert-warning mb-0 small';
            statusVerifikasi.textContent =
                'Checklist belum lengkap. Periksa seluruh poin terlebih dahulu.';
        }

        const bolehSelesai =
            semuaDicentang &&
            tandaTangan.checked &&
            !perluPerbaikan.checked &&
            !penyerahanSelesai;

        tombolSelesai.disabled = !bolehSelesai;
    }

    perluPerbaikan.addEventListener('change', function() {
        formPerbaikan.style.display = this.checked ? 'block' : 'none';

        perbaikanDiajukan = false;

        if (this.checked) {
            pesanPenyerahan.innerHTML =
                '<div class="alert alert-warning small">Penyerahan ditunda sampai racikan diperbaiki dan diverifikasi kembali.</div>';
        } else {
            pesanPenyerahan.innerHTML = '';
            document.getElementById('pesanPerbaikan').innerHTML = '';
        }

        periksaVerifikasi();
    });

    checklist.forEach(function(item) {
        item.addEventListener('change', periksaVerifikasi);
    });

    tandaTangan.addEventListener('change', periksaVerifikasi);

    alasanPerbaikan.addEventListener('input', function() {
        perbaikanDiajukan = false;
        periksaVerifikasi();
    });

    document.getElementById('tombolPerbaikan')
        .addEventListener('click', function() {

            if (alasanPerbaikan.value.trim() === '') {
                alert('Alasan perbaikan wajib diisi.');
                return;
            }

            perbaikanDiajukan = true;

            document.getElementById('pesanPerbaikan').innerHTML =
                '<div class="alert alert-warning small"><i class="bi bi-arrow-repeat me-1"></i>Simulasi: Permintaan perbaikan racikan telah dicatat. Penyerahan tetap ditunda sampai racikan diperbaiki dan diperiksa ulang.</div>';

            periksaVerifikasi();
        });

    tombolSelesai.addEventListener('click', function() {
        if (tombolSelesai.disabled) {
            return;
        }

        penyerahanSelesai = true;

        pesanPenyerahan.innerHTML =
            '<div class="alert alert-success"><i class="bi bi-check-circle-fill me-2"></i>Simulasi: Verifikasi selesai dan obat berhasil diserahkan kepada pasien.</div>';

        tombolSelesai.disabled = true;
        periksaVerifikasi();
    });

    periksaVerifikasi();
</script>
@endsection
