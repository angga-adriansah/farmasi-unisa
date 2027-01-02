@extends('layouts.farmasi')

@section('title', 'Pemanggilan Pasien')
@section('page-title', 'Pemanggilan Pasien')

@section('content')

<style>
    .panggil-page { color:#263b36; }
    .panggil-card {
        border:1px solid #e6eeea;
        border-radius:14px;
        box-shadow:0 3px 12px rgba(20,60,48,.05);
    }
    .panggil-heading { margin-bottom:24px; }
    .panggil-heading h3 { font-weight:700; }
    .summary-label { color:#7d8b84; font-size:13px; }
    .summary-number { font-size:29px; font-weight:700; margin:5px 0 0; }
    .summary-icon {
        width:43px;
        height:43px;
        border-radius:12px;
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:20px;
    }
    .icon-ready { background:#e5f7ed; color:#168153; }
    .icon-call { background:#e8f1ff; color:#2866ad; }
    .icon-done { background:#f0f2f1; color:#65736d; }
    .section-title { font-size:16px; font-weight:700; }
    .table thead th {
        background:#f3f7f5;
        color:#53665e;
        font-size:12px;
        text-transform:uppercase;
        white-space:nowrap;
        padding:14px;
    }
    .table tbody td {
        font-size:13px;
        padding:14px;
        vertical-align:middle;
    }
    .patient-name { font-weight:600; color:#263b36; }
    .patient-code { font-size:11px; color:#87948e; }
    .status-pill {
        display:inline-block;
        padding:6px 10px;
        border-radius:20px;
        font-size:11px;
        font-weight:600;
        white-space:nowrap;
    }
    .status-ready { background:#e5f7ed; color:#14784f; }
    .status-calling { background:#e8f1ff; color:#2866ad; }
    .status-waiting { background:#fff3d9; color:#946500; }
    .status-skipped { background:#fde9e7; color:#b53f36; }
    .status-done { background:#edf0ee; color:#65736d; }
    .btn-call {
        background:#0d725b;
        color:#fff;
        border:0;
        border-radius:7px;
        padding:7px 12px;
        font-size:12px;
    }
    .btn-call:hover { background:#095a48; color:white; }
    .btn-verify {
        background:#e5f7ed;
        color:#14784f;
        border:1px solid #c8e9d6;
        border-radius:7px;
        padding:7px 12px;
        font-size:12px;
        text-decoration:none;
        display:inline-block;
    }
    .btn-verify:hover { background:#d3efdf; color:#126342; }
    .btn-skip {
        background:#fff;
        color:#bd4a40;
        border:1px solid #edceca;
        border-radius:7px;
        padding:7px 12px;
        font-size:12px;
    }
    .btn-skip:hover { background:#fff1ef; }
    .call-info {
        background:#edf6f2;
        color:#245c49;
        border:1px solid #d7e9df;
        border-radius:9px;
        padding:14px 16px;
        font-size:13px;
    }
    .action-group { display:flex; flex-wrap:wrap; gap:6px; }
    .empty-action { color:#89958f; font-size:12px; }
</style>

<div class="container-fluid panggil-page">

    <div class="panggil-heading">
        <h3>Pemanggilan Pasien</h3>
        <p class="text-muted mb-0">
            Kelola antrean pasien yang telah selesai diracik dan siap mengambil obat.
        </p>
    </div>

    {{-- Ringkasan antrean --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card panggil-card h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="summary-label">Siap Diserahkan</div>
                            <div class="summary-number text-success" id="jumlahSiap">1</div>
                        </div>
                        <div class="summary-icon icon-ready">
                            <i class="bi bi-person-check"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card panggil-card h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="summary-label">Sedang Dipanggil</div>
                            <div class="summary-number text-primary" id="jumlahDipanggil">0</div>
                        </div>
                        <div class="summary-icon icon-call">
                            <i class="bi bi-megaphone"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card panggil-card h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="summary-label">Sudah Diserahkan</div>
                            <div class="summary-number text-secondary" id="jumlahDiserahkan">2</div>
                        </div>
                        <div class="summary-icon icon-done">
                            <i class="bi bi-check2-all"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Antrean loket --}}
    <div class="card panggil-card">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <div>
                    <h5 class="section-title mb-1">Antrean Loket Farmasi</h5>
                    <small class="text-muted">
                        Daftar pasien yang menunggu pengambilan obat.
                    </small>
                </div>
                <span class="status-pill status-ready">
                    <i class="bi bi-circle-fill me-1" style="font-size:7px;"></i>
                    Layanan Aktif
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>No. Antrean</th>
                            <th>Nama Pasien</th>
                            <th>No. E-Resep</th>
                            <th>Status</th>
                            <th>Jumlah Panggilan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr id="pasien001"
                            data-status="siap"
                            data-panggilan="0">

                            <td>
                                <strong>001</strong>
                            </td>

                            <td>
                                <div class="patient-name">Siti Aminah</div>
                                <div class="patient-code">Pasien Farmasi</div>
                            </td>

                            <td>RSP-002</td>

                            <td class="status-pasien">
                                <span class="status-pill status-ready">
                                    Siap Diserahkan
                                </span>
                            </td>

                            <td class="jumlah-panggilan">0/3</td>

                            <td class="aksi-pasien">
                                <div class="action-group">
                                    <button type="button"
                                        class="btn-call"
                                        onclick="panggilPasien('pasien001')">
                                        <i class="bi bi-megaphone me-1"></i>
                                        Panggil
                                    </button>

                                    <a href="{{ route('farmasi.verifikasi') }}"
                                        class="btn-verify">
                                        <i class="bi bi-shield-check me-1"></i>
                                        Verifikasi
                                    </a>
                                </div>
                            </td>
                        </tr>

                        <tr id="pasien002"
                            data-status="menunggu"
                            data-panggilan="1">

                            <td>
                                <strong>002</strong>
                            </td>

                            <td>
                                <div class="patient-name">Andi Pratama</div>
                                <div class="patient-code">Pasien Farmasi</div>
                            </td>

                            <td>RSP-004</td>

                            <td class="status-pasien">
                                <span class="status-pill status-waiting">
                                    Menunggu
                                </span>
                            </td>

                            <td class="jumlah-panggilan">1/3</td>

                            <td class="aksi-pasien">
                                <div class="action-group">
                                    <button type="button"
                                        class="btn-call"
                                        onclick="panggilPasien('pasien002')">
                                        <i class="bi bi-megaphone me-1"></i>
                                        Panggil Ulang
                                    </button>

                                    <button type="button"
                                        class="btn-skip"
                                        onclick="lewatiPasien('pasien002')">
                                        Lewati
                                    </button>
                                </div>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>

            <div class="call-info mt-3">
                <i class="bi bi-info-circle-fill me-1"></i>
                Pasien dapat dipanggil maksimal 3 kali. Jika belum merespons,
                petugas dapat melewati antrean. Setelah pasien datang,
                lanjutkan ke tahap verifikasi penyerahan obat.
            </div>

        </div>
    </div>

</div>

@endsection

@section('scripts')
<script>
    function panggilPasien(id) {
        const pasien = document.getElementById(id);
        let jumlah = Number(pasien.dataset.panggilan);

        if (pasien.dataset.status === 'dilewati') {
            alert('Antrean pasien sudah dilewati.');
            return;
        }

        if (jumlah >= 3) {
            alert('Batas maksimal panggilan sudah tercapai.');
            return;
        }

        jumlah++;

        pasien.dataset.panggilan = jumlah;
        pasien.dataset.status = 'dipanggil';

        pasien.querySelector('.jumlah-panggilan').textContent = jumlah + '/3';

        pasien.querySelector('.status-pasien').innerHTML =
            '<span class="status-pill status-calling">Sedang Dipanggil</span>';

        const aksi = pasien.querySelector('.aksi-pasien');

        if (jumlah < 3) {
            aksi.innerHTML = `
                <div class="action-group">
                    <button type="button" class="btn-call"
                        onclick="panggilPasien('${id}')">
                        <i class="bi bi-megaphone me-1"></i>
                        Panggil Ulang
                    </button>
                    <button type="button" class="btn-skip"
                        onclick="lewatiPasien('${id}')">
                        Lewati
                    </button>
                    <a href="{{ route('farmasi.verifikasi') }}" class="btn-verify">
                        Verifikasi
                    </a>
                </div>
            `;
        } else {
            aksi.innerHTML = `
                <div class="action-group">
                    <button type="button" class="btn btn-secondary btn-sm" disabled>
                        Batas Panggilan Tercapai
                    </button>
                    <button type="button" class="btn-skip"
                        onclick="lewatiPasien('${id}')">
                        Lewati
                    </button>
                </div>
            `;
        }

        updateRingkasan();

        alert('Pasien berhasil dipanggil. Panggilan ke-' + jumlah);
    }

    function lewatiPasien(id) {
        const pasien = document.getElementById(id);

        pasien.dataset.status = 'dilewati';

        pasien.querySelector('.status-pasien').innerHTML =
            '<span class="status-pill status-skipped">Antrean Dilewati</span>';

        pasien.querySelector('.aksi-pasien').innerHTML =
            '<span class="empty-action">Tidak ada aksi</span>';

        updateRingkasan();

        alert('Antrean pasien berhasil dilewati.');
    }

    function updateRingkasan() {
        const semuaPasien = document.querySelectorAll(
            '.panggil-page tbody tr'
        );

        let siap = 0;
        let dipanggil = 0;

        semuaPasien.forEach(function(pasien) {
            const status = pasien.dataset.status;

            if (status === 'siap' || status === 'menunggu') {
                siap++;
            }

            if (status === 'dipanggil') {
                dipanggil++;
            }
        });

        document.getElementById('jumlahSiap').textContent = siap;
        document.getElementById('jumlahDipanggil').textContent = dipanggil;
    }
</script>
@endsection
