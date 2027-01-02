@extends('layouts.farmasi')

@section('title', 'Meja Racik FEFO')
@section('page-title', 'Meja Racik FEFO')

@section('content')

<style>
    .racik-page { color:#263b36; }
    .racik-card {
        border:1px solid #e6eeea;
        border-radius:14px;
        box-shadow:0 3px 12px rgba(20,60,48,.05);
    }
    .racik-heading { margin-bottom:24px; }
    .racik-heading h3 { font-weight:700; }
    .section-title { font-size:16px; font-weight:700; }
    .info-label { color:#82908a; font-size:12px; margin-bottom:4px; }
    .info-value { font-weight:600; }
    .status-pill {
        padding:6px 11px;
        border-radius:20px;
        font-size:12px;
        font-weight:600;
    }
    .pill-paid { background:#e5f7ed; color:#14784f; }
    .pill-ready { background:#e8f1ff; color:#2866ad; }
    .fefo-first {
        background:#e6f6ed;
        color:#14784f;
        padding:5px 9px;
        border-radius:7px;
        font-size:11px;
        font-weight:700;
    }
    .fefo-next {
        background:#f0f2f1;
        color:#65736d;
        padding:5px 9px;
        border-radius:7px;
        font-size:11px;
    }
    .table thead th {
        background:#f3f7f5;
        color:#53665e;
        font-size:12px;
        text-transform:uppercase;
        white-space:nowrap;
        padding:13px;
    }
    .table tbody td {
        font-size:13px;
        padding:13px;
        vertical-align:middle;
    }
    .stock-good { color:#168153; font-weight:600; }
    .btn-finish {
        background:#0d725b;
        border:0;
        color:white;
        padding:10px 18px;
        border-radius:8px;
    }
    .btn-finish:hover { background:#095a48; color:white; }
    .medicine-name { font-weight:600; }
    .fefo-info {
        background:#edf6f2;
        color:#245c49;
        border:1px solid #d7e9df;
        border-radius:9px;
        padding:14px 16px;
        font-size:13px;
    }
    .etiket-paper {
        max-width:380px;
        margin:auto;
        padding:22px;
        background:#fff;
        color:#222;
        border:1px dashed #aeb8b2;
        border-radius:8px;
        font-family:Arial,sans-serif;
    }
    .etiket-paper hr {
        border:0;
        border-top:1px dashed #777;
        margin:14px 0;
    }
    .etiket-row {
        display:flex;
        justify-content:space-between;
        gap:10px;
        font-size:12px;
        margin:5px 0;
    }
    @media print {
        body * { visibility:hidden !important; }
        #isiEtiket, #isiEtiket * { visibility:visible !important; }
        #isiEtiket {
            display:block !important;
            position:absolute;
            left:0;
            top:0;
            width:100%;
            max-width:100%;
            border:0;
            margin:0;
            padding:10px;
        }
    }
</style>

<div class="container-fluid racik-page">

    <div class="racik-heading">
        <h3>Meja Racik FEFO</h3>
        <p class="text-muted mb-0">
            Pengelolaan dan penyiapan obat berdasarkan resep elektronik serta
            prioritas tanggal kedaluwarsa.
        </p>
    </div>

    {{-- Identitas resep --}}
    <div class="card racik-card mb-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <h5 class="section-title mb-0">
                    <i class="bi bi-person-vcard me-2 text-success"></i>
                    Identitas Pasien dan Resep
                </h5>
                <span class="status-pill pill-paid">
                    <i class="bi bi-check-circle me-1"></i>
                    Pembayaran Lunas
                </span>
            </div>

            <div class="row g-3">
                <div class="col-md-3">
                    <div class="info-label">Nama Pasien</div>
                    <div class="info-value">Siti Aminah</div>
                </div>
                <div class="col-md-3">
                    <div class="info-label">Nomor E-Resep</div>
                    <div class="info-value">RSP-002</div>
                </div>
                <div class="col-md-3">
                    <div class="info-label">Nomor Antrean</div>
                    <div class="info-value">002</div>
                </div>
                <div class="col-md-3">
                    <div class="info-label">Tanggal Resep</div>
                    <div class="info-value">02 Januari 2027</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Daftar obat --}}
    <div class="card racik-card mb-4">
        <div class="card-body p-4">
            <h5 class="section-title mb-3">
                <i class="bi bi-capsule me-2 text-success"></i>
                Daftar Obat dan Instruksi Resep
            </h5>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Obat</th>
                            <th>Dosis</th>
                            <th>Jumlah</th>
                            <th>Aturan Pakai</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td class="medicine-name">Paracetamol</td>
                            <td>500 mg</td>
                            <td>10 tablet</td>
                            <td>3 kali sehari</td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td class="medicine-name">Vitamin C</td>
                            <td>50 mg</td>
                            <td>10 tablet</td>
                            <td>1 kali sehari</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Pemilihan batch FEFO --}}
    <div class="card racik-card mb-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                <h5 class="section-title mb-0">
                    <i class="bi bi-box-seam me-2 text-success"></i>
                    Meja Racik dan Pemilihan Batch Obat
                </h5>
                <span class="status-pill pill-ready">
                    FEFO: First Expired, First Out
                </span>
            </div>

            <div class="fefo-info mb-3">
                <i class="bi bi-info-circle-fill me-1"></i>
                Prioritaskan batch obat dengan tanggal kedaluwarsa paling dekat
                selama batch masih layak digunakan dan stok tersedia.
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Nama Obat</th>
                            <th>Nomor Batch</th>
                            <th>Tanggal Kedaluwarsa</th>
                            <th>Stok Batch</th>
                            <th>Lokasi Rak</th>
                            <th>Prioritas FEFO</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="medicine-name">Paracetamol 500 mg</td>
                            <td>PCM-A01</td>
                            <td>15 Maret 2027</td>
                            <td>60 tablet</td>
                            <td>Rak A1</td>
                            <td><span class="fefo-first">Prioritas 1</span></td>
                        </tr>
                        <tr>
                            <td class="medicine-name">Paracetamol 500 mg</td>
                            <td>PCM-A02</td>
                            <td>20 Juni 2027</td>
                            <td>40 tablet</td>
                            <td>Rak A2</td>
                            <td><span class="fefo-next">Prioritas 2</span></td>
                        </tr>
                        <tr>
                            <td class="medicine-name">Vitamin C 50 mg</td>
                            <td>VTC-B01</td>
                            <td>10 Februari 2027</td>
                            <td>5 tablet</td>
                            <td>Rak B1</td>
                            <td><span class="fefo-first">Prioritas 1</span></td>
                        </tr>
                        <tr>
                            <td class="medicine-name">Vitamin C 50 mg</td>
                            <td>VTC-B02</td>
                            <td>10 Mei 2027</td>
                            <td>8 tablet</td>
                            <td>Rak B2</td>
                            <td><span class="fefo-next">Prioritas 2</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Validasi stok --}}
    <div class="card racik-card mb-4">
        <div class="card-body p-4">
            <h5 class="section-title mb-3">
                <i class="bi bi-clipboard-check me-2 text-success"></i>
                Validasi Ketersediaan Stok
            </h5>

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Nama Obat</th>
                            <th>Total Stok</th>
                            <th>Kebutuhan Resep</th>
                            <th>Sisa Setelah Diambil</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="medicine-name">Paracetamol 500 mg</td>
                            <td>100 tablet</td>
                            <td>10 tablet</td>
                            <td>90 tablet</td>
                            <td><span class="stock-good">Stok Cukup</span></td>
                        </tr>
                        <tr>
                            <td class="medicine-name">Vitamin C 50 mg</td>
                            <td>13 tablet</td>
                            <td>10 tablet</td>
                            <td>3 tablet</td>
                            <td><span class="stock-good">Stok Cukup</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="alert alert-success mt-3 mb-3">
                <i class="bi bi-check-circle-fill me-2"></i>
                Seluruh kebutuhan obat tersedia. Proses peracikan dapat dilanjutkan.
            </div>

            <button type="button" class="btn-finish" id="selesaikanRacikan">
                <i class="bi bi-check-circle me-1"></i>
                Selesaikan Peracikan
            </button>
            <small class="text-muted ms-2">
                Setelah selesai, lanjutkan ke proses cetak E-Tiket.
            </small>
        </div>
    </div>

    {{-- Pratinjau E-Tiket --}}
    <div class="card racik-card mb-4" id="areaEtiket" style="display:none;">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                <h5 class="section-title mb-0">
                    <i class="bi bi-printer me-2 text-success"></i>
                    Pratinjau Cetak E-Tiket
                </h5>
                <span class="status-pill pill-ready">Siap Dicetak</span>
            </div>

            <div class="etiket-paper" id="isiEtiket">
                <div class="text-center">
                    <h5 class="fw-bold mb-1">KLINIK DSM UNISA</h5>
                    <div style="font-size:11px;">INSTALASI FARMASI</div>
                    <hr>
                    <strong style="font-size:14px;">ETIKET OBAT PASIEN</strong>
                </div>

                <hr>

                <div class="etiket-row">
                    <strong>No. Resep</strong>
                    <span>RSP-002</span>
                </div>
                <div class="etiket-row">
                    <strong>Nama Pasien</strong>
                    <span>Siti Aminah</span>
                </div>
                <div class="etiket-row">
                    <strong>Tanggal</strong>
                    <span>02 Januari 2027</span>
                </div>

                <hr>

                <div class="mb-3">
                    <strong>PARACETAMOL 500 MG</strong>
                    <div style="font-size:12px;">Jumlah: 10 tablet</div>
                    <div style="font-size:12px; margin-top:8px;">Aturan pakai:</div>
                    <strong>3 kali sehari</strong>
                </div>

                <hr>

                <div class="mb-3">
                    <strong>VITAMIN C 50 MG</strong>
                    <div style="font-size:12px;">Jumlah: 10 tablet</div>
                    <div style="font-size:12px; margin-top:8px;">Aturan pakai:</div>
                    <strong>1 kali sehari</strong>
                </div>

                <hr>

                <div class="text-center" style="font-size:11px;">
                    Gunakan obat sesuai aturan pakai.
                    <br>
                    Simpan obat sesuai petunjuk.
                    <br><br>
                    Terima kasih.
                </div>
            </div>

            <div class="d-flex justify-content-center gap-2 mt-4">
                <button type="button" class="btn btn-outline-secondary"
                    id="tutupEtiket">
                    Tutup Pratinjau
                </button>
                <button type="button" class="btn-finish"
                    id="cetakEtiket">
                    <i class="bi bi-printer me-1"></i>
                    Cetak E-Tiket
                </button>
            </div>
        </div>
    </div>

</div>

@endsection

@section('scripts')
<script>
    const tombolSelesai = document.getElementById('selesaikanRacikan');
    const areaEtiket = document.getElementById('areaEtiket');
    const tombolTutup = document.getElementById('tutupEtiket');
    const tombolCetak = document.getElementById('cetakEtiket');

    tombolSelesai.addEventListener('click', function () {
        areaEtiket.style.display = 'block';

        areaEtiket.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    });

    tombolTutup.addEventListener('click', function () {
        areaEtiket.style.display = 'none';
    });

    tombolCetak.addEventListener('click', function () {
        window.print();
    });
</script>
@endsection
