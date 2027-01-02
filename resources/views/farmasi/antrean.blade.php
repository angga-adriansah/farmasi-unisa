@extends('layouts.farmasi')

@section('title', 'Antrean E-Resep')
@section('page-title', 'Antrean E-Resep')

@section('content')

<style>
    .antrean-page {
        color: #263b36;
    }

    .antrean-heading {
        margin-bottom: 24px;
    }

    .antrean-heading h3 {
        font-weight: 700;
        margin-bottom: 5px;
    }

    .antrean-card {
        border: 1px solid #e8efec;
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(20, 60, 48, .05);
    }

    .summary-card {
        padding: 20px;
        height: 100%;
    }

    .summary-label {
        color: #71817b;
        font-size: 13px;
        margin-bottom: 8px;
    }

    .summary-number {
        font-size: 27px;
        font-weight: 700;
        margin: 0;
    }

    .summary-icon {
        width: 43px;
        height: 43px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .icon-total {
        background: #e8f1ff;
        color: #2873cf;
    }

    .icon-unpaid {
        background: #fff0ef;
        color: #dc5353;
    }

    .icon-paid {
        background: #e7f7ef;
        color: #18875b;
    }

    .payment-badge {
        display: inline-block;
        padding: 7px 11px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .payment-unpaid {
        color: #bd3434;
        background: #ffeded;
    }

    .payment-paid {
        color: #14784f;
        background: #e5f7ed;
    }

    .btn-process {
        background: #0d725b;
        color: white;
        border: none;
        border-radius: 7px;
        padding: 7px 12px;
        font-size: 13px;
    }

    .btn-process:hover {
        background: #095a48;
        color: white;
    }

    .btn-locked {
        background: #edf0ef;
        color: #89938f;
        border: 1px solid #e1e6e3;
        border-radius: 7px;
        padding: 7px 12px;
        font-size: 13px;
        cursor: not-allowed;
    }

    .table thead th {
        background: #f4f8f6;
        color: #53665e;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .3px;
        padding: 14px;
        white-space: nowrap;
    }

    .table tbody td {
        padding: 15px 14px;
        font-size: 13px;
        vertical-align: middle;
    }

    .patient-name {
        font-weight: 600;
        color: #263b36;
    }

    .recipe-number {
        color: #55736a;
        font-weight: 600;
    }

    .lock-info {
        background: #fff8e5;
        border: 1px solid #f5e5ad;
        color: #82651b;
        border-radius: 9px;
        padding: 14px 16px;
        font-size: 13px;
    }

    .search-control {
        min-width: 220px;
    }

    @media (max-width: 576px) {
        .search-control {
            min-width: 100%;
        }
    }
</style>

<div class="container-fluid antrean-page">

    <div class="antrean-heading">
        <h3>Antrean E-Resep</h3>
        <p class="text-muted mb-0">
            Daftar resep elektronik yang diterima oleh instalasi farmasi.
        </p>
    </div>

    {{-- Ringkasan antrean --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card antrean-card summary-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="summary-label">Total Antrean</div>
                        <p class="summary-number" id="totalAntrean">3</p>
                    </div>
                    <div class="summary-icon icon-total">
                        <i class="bi bi-receipt"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card antrean-card summary-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="summary-label">Belum Dibayar</div>
                        <p class="summary-number text-danger" id="totalBelumBayar">2</p>
                    </div>
                    <div class="summary-icon icon-unpaid">
                        <i class="bi bi-lock"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card antrean-card summary-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="summary-label">Sudah Dibayar</div>
                        <p class="summary-number text-success" id="totalLunas">1</p>
                    </div>
                    <div class="summary-icon icon-paid">
                        <i class="bi bi-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Tabel antrean --}}
    <div class="card antrean-card">
        <div class="card-body p-3 p-md-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

                <div>
                    <h5 class="fw-bold mb-1">Daftar E-Resep Masuk</h5>
                    <small class="text-muted">
                        Data contoh untuk simulasi pelayanan farmasi
                    </small>
                </div>

                <button type="button" class="btn btn-outline-success btn-sm"
                    onclick="location.reload()">
                    <i class="bi bi-arrow-clockwise me-1"></i>
                    Refresh
                </button>

            </div>

            <div class="d-flex flex-wrap gap-2 mb-3">

                <input type="text" id="searchResep"
                    class="form-control form-control-sm search-control"
                    placeholder="Cari nama pasien atau nomor resep...">

                <select id="filterPembayaran"
                    class="form-select form-select-sm"
                    style="max-width: 190px;">
                    <option value="semua">Semua Pembayaran</option>
                    <option value="lunas">Sudah Dibayar</option>
                    <option value="belum">Belum Dibayar</option>
                </select>

            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Pasien</th>
                            <th>Nomor E-Resep</th>
                            <th>Tanggal Masuk</th>
                            <th>Status Pembayaran</th>
                            <th>Status Antrean</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="tabelAntrean">

                        <tr data-payment="belum">
                            <td>01</td>
                            <td>
                                <span class="patient-name">Andi Pratama</span>
                            </td>
                            <td>
                                <span class="recipe-number">RSP-001</span>
                            </td>
                            <td>02 Januari 2027</td>
                            <td>
                                <span class="payment-badge payment-unpaid">
                                    <i class="bi bi-x-circle me-1"></i>
                                    Belum Lunas
                                </span>
                            </td>
                            <td>
                                <span class="text-muted">Menunggu Pembayaran</span>
                            </td>
                            <td>
                                <button class="btn-locked" disabled
                                    title="Resep terkunci karena belum lunas">
                                    <i class="bi bi-lock-fill me-1"></i>
                                    Terkunci
                                </button>
                            </td>
                        </tr>

                        <tr data-payment="lunas">
                            <td>02</td>
                            <td>
                                <span class="patient-name">Siti Aminah</span>
                            </td>
                            <td>
                                <span class="recipe-number">RSP-002</span>
                            </td>
                            <td>02 Januari 2027</td>
                            <td>
                                <span class="payment-badge payment-paid">
                                    <i class="bi bi-check-circle me-1"></i>
                                    Lunas
                                </span>
                            </td>
                            <td>
                                <span class="text-success">Siap Diproses</span>
                            </td>
                            <td>
                                <a href="{{ route('farmasi.peracikan') }}"
                                    class="btn btn-process">
                                    <i class="bi bi-capsule me-1"></i>
                                    Proses Resep
                                </a>
                            </td>
                        </tr>

                        <tr data-payment="belum">
                            <td>03</td>
                            <td>
                                <span class="patient-name">Budi Santoso</span>
                            </td>
                            <td>
                                <span class="recipe-number">RSP-003</span>
                            </td>
                            <td>02 Januari 2027</td>
                            <td>
                                <span class="payment-badge payment-unpaid">
                                    <i class="bi bi-x-circle me-1"></i>
                                    Belum Lunas
                                </span>
                            </td>
                            <td>
                                <span class="text-muted">Menunggu Pembayaran</span>
                            </td>
                            <td>
                                <button class="btn-locked" disabled
                                    title="Resep terkunci karena belum lunas">
                                    <i class="bi bi-lock-fill me-1"></i>
                                    Terkunci
                                </button>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>

            <div id="hasilKosong" class="text-center text-muted py-4"
                style="display: none;">
                <i class="bi bi-search fs-3 d-block mb-2"></i>
                Data antrean tidak ditemukan.
            </div>

            <div class="lock-info mt-4">
                <div class="d-flex align-items-start gap-2">
                    <i class="bi bi-shield-lock-fill fs-5"></i>
                    <div>
                        <strong>Pengamanan Pembayaran Resep</strong>
                        <div class="mt-1">
                            E-Resep dengan status Belum Lunas tidak dapat diproses
                            atau masuk ke tahap peracikan. Tombol proses hanya
                            tersedia untuk resep dengan status pembayaran Lunas.
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between flex-wrap gap-2 mt-3">
                <small class="text-muted">
                    <i class="bi bi-info-circle me-1"></i>
                    E-Resep ditampilkan sebagai data simulasi.
                </small>
                <small class="text-muted">
                    Terakhir diperbarui: <span id="waktuUpdate">-</span>
                </small>
            </div>

        </div>
    </div>

</div>

@endsection

@section('scripts')
<script>
    function updateWaktu() {
        document.getElementById('waktuUpdate').textContent =
            new Date().toLocaleTimeString('id-ID');
    }

    function filterAntrean() {
        const keyword = document.getElementById('searchResep')
            .value.toLowerCase();

        const filter = document.getElementById('filterPembayaran').value;
        const rows = document.querySelectorAll('#tabelAntrean tr');

        let ditemukan = 0;

        rows.forEach(function(row) {
            const teks = row.textContent.toLowerCase();
            const pembayaran = row.dataset.payment;

            const cocokKeyword = teks.includes(keyword);
            const cocokFilter = filter === 'semua' || pembayaran === filter;

            if (cocokKeyword && cocokFilter) {
                row.style.display = '';
                ditemukan++;
            } else {
                row.style.display = 'none';
            }
        });

        document.getElementById('hasilKosong').style.display =
            ditemukan === 0 ? 'block' : 'none';
    }

    document.getElementById('searchResep')
        .addEventListener('input', filterAntrean);

    document.getElementById('filterPembayaran')
        .addEventListener('change', filterAntrean);

    updateWaktu();
</script>
@endsection
