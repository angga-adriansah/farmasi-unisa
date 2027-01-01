```php
@extends('layouts.farmasi')

@section('title', 'Verifikasi dan Penyerahan')
@section('page-title', 'Verifikasi dan Penyerahan')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Verifikasi & Penyerahan Obat</h3>
        <p class="text-muted">Pemeriksaan akhir sebelum obat diserahkan kepada pasien.</p>
    </div>

    <div class="row g-3">

        <!-- Identitas Pasien -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Identitas Pasien</h5>

                    <p><strong>Nama:</strong> Siti Aminah</p>
                    <p><strong>No. Resep:</strong> RSP-002</p>
                    <p><strong>No. Antrean:</strong> 001</p>
                    <p><strong>Tanggal:</strong> 02 Januari 2027</p>

                    <span class="badge bg-success">Siap Diverifikasi</span>
                </div>
            </div>
        </div>

        <!-- Checklist Verifikasi -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">

                    <h5 class="fw-bold mb-3">Checklist Verifikasi</h5>

                    <div class="form-check mb-3">
                        <input class="form-check-input checklist" type="checkbox" id="identitas">
                        <label class="form-check-label" for="identitas">
                            Identitas pasien sudah sesuai.
                        </label>
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input checklist" type="checkbox" id="obat">
                        <label class="form-check-label" for="obat">
                            Nama dan jenis obat sudah sesuai resep.
                        </label>
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input checklist" type="checkbox" id="jumlah">
                        <label class="form-check-label" for="jumlah">
                            Jumlah dan aturan pakai obat sudah sesuai.
                        </label>
                    </div>

                    <div id="statusVerifikasi" class="alert alert-warning mb-0">
                        Checklist belum lengkap.
                    </div>

                </div>
            </div>
        </div>

        <!-- Perbaikan Racikan -->
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">

                    <h5 class="fw-bold mb-3">Perbaikan Racikan</h5>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="perluPerbaikan">
                        <label class="form-check-label" for="perluPerbaikan">
                            Terdapat ketidaksesuaian dan racikan perlu diperbaiki.
                        </label>
                    </div>

                    <div id="formPerbaikan" style="display:none;">
                        <label class="form-label">Alasan perbaikan</label>

                        <textarea class="form-control" id="alasanPerbaikan" rows="3"
                            placeholder="Tuliskan alasan perbaikan racikan..."></textarea>

                        <button type="button" class="btn btn-warning mt-3"
                            onclick="ajukanPerbaikan()">
                            <i class="bi bi-arrow-repeat"></i>
                            Perbaiki Racikan
                        </button>
                    </div>

                    <div id="pesanPerbaikan" class="mt-3"></div>

                </div>
            </div>
        </div>

        <!-- PIO -->
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">

                    <h5 class="fw-bold mb-3">
                        Pemberian Informasi Obat (PIO)
                    </h5>

                    <label class="form-label">Catatan edukasi kepada pasien</label>

                    <textarea class="form-control" id="catatanPIO" rows="3"
                        placeholder="Tuliskan informasi dosis, aturan pakai, dan hal yang perlu diperhatikan pasien..."></textarea>

                    <small class="text-muted">
                        Catatan ini digunakan sebagai dokumentasi edukasi obat.
                    </small>

                </div>
            </div>
        </div>

        <!-- Tanda Tangan -->
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">

                    <h5 class="fw-bold mb-3">Tanda Tangan Penerima</h5>

                    <div class="border rounded p-4 text-center bg-light">
                        <i class="bi bi-pen fs-2 text-secondary"></i>

                        <p class="text-muted mt-2 mb-0">
                            Area tanda tangan pasien akan diintegrasikan
                            dengan fitur dari anggota 4.
                        </p>
                    </div>

                    <div class="form-check mt-3">
                        <input class="form-check-input" type="checkbox" id="tandaTangan">
                        <label class="form-check-label" for="tandaTangan">
                            Tanda tangan penerima sudah tersedia.
                        </label>
                    </div>

                    <button type="button" id="tombolSelesai"
                        class="btn btn-success mt-3" disabled
                        onclick="selesaikanPenyerahan()">
                        <i class="bi bi-check-circle"></i>
                        Selesaikan Penyerahan
                    </button>

                    <div id="pesanPenyerahan" class="mt-3"></div>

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

    function periksaVerifikasi() {

        const semuaDicentang = Array.from(checklist)
            .every(item => item.checked);

        const tandaTangan = document.getElementById('tandaTangan').checked;

        const alasanValid = !perluPerbaikan.checked ||
            alasanPerbaikan.value.trim() !== '';

        if (semuaDicentang) {
            statusVerifikasi.className = 'alert alert-success mb-0';
            statusVerifikasi.textContent =
                'Semua checklist verifikasi sudah lengkap.';
        } else {
            statusVerifikasi.className = 'alert alert-warning mb-0';
            statusVerifikasi.textContent =
                'Checklist belum lengkap.';
        }

        tombolSelesai.disabled =
            !(semuaDicentang && tandaTangan && alasanValid && !perluPerbaikan.checked);
    }

    perluPerbaikan.addEventListener('change', function() {

        formPerbaikan.style.display =
            this.checked ? 'block' : 'none';

        if (this.checked) {
            document.getElementById('pesanPenyerahan').innerHTML =
                '<div class="alert alert-warning">Penyerahan ditunda sampai racikan diperbaiki dan diverifikasi kembali.</div>';
        } else {
            document.getElementById('pesanPenyerahan').innerHTML = '';
        }

        periksaVerifikasi();
    });

    checklist.forEach(function(item) {
        item.addEventListener('change', periksaVerifikasi);
    });

    document.getElementById('tandaTangan')
        .addEventListener('change', periksaVerifikasi);

    alasanPerbaikan.addEventListener('input', periksaVerifikasi);

    function ajukanPerbaikan() {

        if (alasanPerbaikan.value.trim() === '') {
            alert('Alasan perbaikan wajib diisi.');
            return;
        }

        document.getElementById('pesanPerbaikan').innerHTML =
            '<div class="alert alert-warning">Simulasi: Permintaan perbaikan racikan telah dicatat. Penyerahan menunggu racikan diperbaiki dan diperiksa ulang.</div>';

    }

    function selesaikanPenyerahan() {

        if (tombolSelesai.disabled) {
            return;
        }

        document.getElementById('pesanPenyerahan').innerHTML =
            '<div class="alert alert-success"><i class="bi bi-check-circle"></i> Simulasi: Verifikasi selesai dan obat berhasil diserahkan kepada pasien.</div>';

        tombolSelesai.disabled = true;

    }

    periksaVerifikasi();

</script>
@endsection
```