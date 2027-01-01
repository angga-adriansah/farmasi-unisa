
@extends('layouts.farmasi')

@section('title', 'Peracikan Obat')
@section('page-title', 'Peracikan Obat')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Peracikan Obat</h3>
        <p class="text-muted">Detail resep dan proses peracikan obat pasien.</p>
    </div>

    <div class="row g-3">

        <!-- Identitas Pasien -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Identitas Pasien</h5>

                    <p><strong>Nama:</strong> Siti Aminah</p>
                    <p><strong>No. Resep:</strong> RSP-002</p>
                    <p><strong>No. Antrean:</strong> 002</p>
                    <p><strong>Tanggal:</strong> 02 Januari 2027</p>

                    <span class="badge bg-success">Sudah Dibayar</span>
                </div>
            </div>
        </div>

        <!-- Daftar Obat -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">

                    <h5 class="fw-bold mb-3">Daftar Obat dan Instruksi</h5>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama Obat</th>
                                    <th>Jumlah</th>
                                    <th>Dosis</th>
                                    <th>Aturan Pakai</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr>
                                    <td>Paracetamol</td>
                                    <td>10 tablet</td>
                                    <td>500 mg</td>
                                    <td>3 kali sehari</td>
                                </tr>
                                <tr>
                                    <td>Vitamin C</td>
                                    <td>10 tablet</td>
                                    <td>50 mg</td>
                                    <td>1 kali sehari</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        <h6 class="fw-bold">Catatan Racikan</h6>
                        <p class="text-muted mb-0">
                            Contoh: Siapkan obat sesuai instruksi resep.
                        </p>
                    </div>

                </div>
            </div>
        </div>

        <!-- Informasi Stok -->
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">

                    <h5 class="fw-bold mb-3">Informasi Stok Obat</h5>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama Obat</th>
                                    <th>Stok Fisik Tersedia</th>
                                    <th>Kebutuhan</th>
                                    <th>Lokasi Rak</th>
                                    <th>Status Stok</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr class="data-stok" data-stok="100" data-kebutuhan="10">
                                    <td>Paracetamol</td>
                                    <td>100 tablet</td>
                                    <td>10 tablet</td>
                                    <td>Rak A1</td>
                                    <td class="status-stok"></td>
                                </tr>

                                <tr class="data-stok" data-stok="5" data-kebutuhan="10">
                                    <td>Vitamin C</td>
                                    <td>5 tablet</td>
                                    <td>10 tablet</td>
                                    <td>Rak B2</td>
                                    <td class="status-stok"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div id="peringatanStok" class="alert alert-danger mt-3">
                        <i class="bi bi-exclamation-triangle"></i>
                        Terdapat obat dengan stok yang tidak mencukupi.
                    </div>

                    <div id="stokAman" class="alert alert-success mt-3" style="display:none;">
                        <i class="bi bi-check-circle"></i>
                        Seluruh stok obat mencukupi kebutuhan resep.
                    </div>

                    <button type="button" id="tombolSelesai" class="btn btn-primary" disabled>
                        <i class="bi bi-check-circle"></i>
                        Selesaikan Peracikan
                    </button>

                    <small id="keteranganTombol" class="text-muted ms-2">
                        Peracikan belum dapat diselesaikan karena stok tidak mencukupi.
                    </small>

                </div>
            </div>
        </div>

    </div>

</div>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const barisStok = document.querySelectorAll('.data-stok');
        const tombolSelesai = document.getElementById('tombolSelesai');
        const peringatanStok = document.getElementById('peringatanStok');
        const stokAman = document.getElementById('stokAman');
        const keteranganTombol = document.getElementById('keteranganTombol');

        let semuaStokCukup = true;

        barisStok.forEach(function (baris) {

            const stok = Number(baris.dataset.stok);
            const kebutuhan = Number(baris.dataset.kebutuhan);
            const kolomStatus = baris.querySelector('.status-stok');

            if (stok >= kebutuhan) {
                kolomStatus.innerHTML =
                    '<span class="badge bg-success">Stok Cukup</span>';
            } else {
                kolomStatus.innerHTML =
                    '<span class="badge bg-danger">Stok Tidak Cukup</span>';

                semuaStokCukup = false;
            }

        });

        if (semuaStokCukup) {
            tombolSelesai.disabled = false;
            peringatanStok.style.display = 'none';
            stokAman.style.display = 'block';
            keteranganTombol.textContent = 'Stok mencukupi untuk peracikan.';
        }

        tombolSelesai.addEventListener('click', function () {
            if (semuaStokCukup) {
                alert('Simulasi: Peracikan berhasil diselesaikan.');
            }
        });

    });
</script>
@endsection
