
@extends('layouts.farmasi')

@section('title', 'Antrean E-Resep')
@section('page-title', 'Antrean E-Resep')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Antrean E-Resep</h3>
        <p class="text-muted">Daftar resep pasien yang masuk ke bagian farmasi.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <div>
                    <h5 class="fw-bold mb-1">Daftar Antrean Resep</h5>
                    <small class="text-muted">
                        Terakhir diperbarui:
                        <span id="waktuUpdate">-</span>
                    </small>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-primary">Data Contoh</span>
                    <button class="btn btn-outline-primary btn-sm" onclick="refreshAntrean()">
                        <i class="bi bi-arrow-clockwise"></i> Refresh
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Nama Pasien</th>
                            <th>No. Resep</th>
                            <th>Tanggal</th>
                            <th>Status Pembayaran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Andi Pratama</td>
                            <td>RSP-001</td>
                            <td>02-01-2027</td>
                            <td>
                                <span class="badge bg-danger">Belum Dibayar</span>
                            </td>
                            <td>
                                <button class="btn btn-secondary btn-sm" disabled>
                                    Proses Resep
                                </button>
                            </td>
                        </tr>

                        <tr>
                            <td>2</td>
                            <td>Siti Aminah</td>
                            <td>RSP-002</td>
                            <td>02-01-2027</td>
                            <td>
                                <span class="badge bg-success">Sudah Dibayar</span>
                            </td>
                            <td>
                                <button class="btn btn-primary btn-sm"
                                    onclick="alert('Fitur proses resep akan dihubungkan dengan sistem nantinya.')">
                                    Proses Resep
                                </button>
                            </td>
                        </tr>

                        <tr>
                            <td>3</td>
                            <td>Budi Santoso</td>
                            <td>RSP-003</td>
                            <td>02-01-2027</td>
                            <td>
                                <span class="badge bg-danger">Belum Dibayar</span>
                            </td>
                            <td>
                                <button class="btn btn-secondary btn-sm" disabled>
                                    Proses Resep
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="alert alert-info mt-3 mb-0">
                <i class="bi bi-info-circle"></i>
                Resep yang belum dibayar tidak dapat diproses oleh petugas farmasi.
            </div>

            <div class="text-muted mt-3">
                <small>
                    <i class="bi bi-arrow-repeat"></i>
                    Halaman dimuat ulang otomatis setiap 15 detik.
                </small>
            </div>

        </div>
    </div>

</div>

@endsection

@section('scripts')
<script>
    function refreshAntrean() {
        location.reload();
    }

    function updateWaktu() {
        const sekarang = new Date();

        document.getElementById('waktuUpdate').textContent =
            sekarang.toLocaleTimeString('id-ID');
    }

    updateWaktu();

    setInterval(function () {
        location.reload();
    }, 15000);
</script>
@endsection
