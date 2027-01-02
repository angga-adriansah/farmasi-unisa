```php
@extends('layouts.farmasi')

@section('title', 'Pemanggilan Pasien')
@section('page-title', 'Pemanggilan Pasien')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">Pemanggilan Pasien</h3>
        <p class="text-muted">Kelola antrean pasien yang siap mengambil obat.</p>
    </div>

    <!-- Ringkasan Antrean -->
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Siap Diserahkan</p>
                    <h2 class="fw-bold text-success" id="jumlahSiap">1</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Sedang Dipanggil</p>
                    <h2 class="fw-bold text-primary" id="jumlahDipanggil">0</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Sudah Diserahkan</p>
                    <h2 class="fw-bold text-secondary" id="jumlahDiserahkan">2</h2>
                </div>
            </div>
        </div>

        <!-- Antrean Loket -->
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">

                    <h5 class="fw-bold mb-3">Antrean Loket</h5>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No.</th>
                                    <th>Nama Pasien</th>
                                    <th>No. Resep</th>
                                    <th>Status</th>
                                    <th>Jumlah Panggilan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                <tr id="pasien001" data-status="siap" data-panggilan="0">
                                    <td>001</td>
                                    <td>Siti Aminah</td>
                                    <td>RSP-002</td>
                                    <td class="status-pasien">
                                        <span class="badge bg-success">Siap Diserahkan</span>
                                    </td>
                                    <td class="jumlah-panggilan">0/3</td>
                                    <td>
                                        <button class="btn btn-primary btn-sm"
                                            onclick="panggilPasien('pasien001')">
                                            Panggil
                                        </button>

                                        <a href="{{ route('farmasi.verifikasi') }}"
                                            class="btn btn-success btn-sm">
                                            Verifikasi
                                        </a>
                                    </td>
                                </tr>

                                <tr id="pasien002" data-status="menunggu" data-panggilan="1">
                                    <td>002</td>
                                    <td>Andi Pratama</td>
                                    <td>RSP-004</td>
                                    <td class="status-pasien">
                                        <span class="badge bg-warning text-dark">Menunggu</span>
                                    </td>
                                    <td class="jumlah-panggilan">1/3</td>
                                    <td class="aksi-pasien">
                                        <button class="btn btn-outline-primary btn-sm"
                                            onclick="panggilPasien('pasien002')">
                                            Panggil Ulang
                                        </button>

                                        <button class="btn btn-outline-danger btn-sm"
                                            onclick="lewatiPasien('pasien002')">
                                            Lewati
                                        </button>
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                    </div>

                    <div class="alert alert-info mb-0">
                        <i class="bi bi-info-circle"></i>
                        Pasien dapat dipanggil atau dipanggil ulang maksimal 3 kali.
                        Jika belum merespons, petugas dapat melewati antrean.
                    </div>

                </div>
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

        if (jumlah >= 3) {
            alert('Batas maksimal panggilan sudah tercapai.');
            return;
        }

        jumlah++;

        pasien.dataset.panggilan = jumlah;
        pasien.querySelector('.jumlah-panggilan').textContent = jumlah + '/3';

        pasien.querySelector('.status-pasien').innerHTML =
            '<span class="badge bg-primary">Sedang Dipanggil</span>';

        const aksi = pasien.querySelector('.aksi-pasien') ||
                     pasien.querySelector('td:last-child');

        if (jumlah < 3) {
            aksi.innerHTML = `
                <button class="btn btn-outline-primary btn-sm"
                    onclick="panggilPasien('${id}')">
                    Panggil Ulang
                </button>

                <button class="btn btn-outline-danger btn-sm"
                    onclick="lewatiPasien('${id}')">
                    Lewati
                </button>

                <a href="{{ route('farmasi.verifikasi') }}"
                    class="btn btn-success btn-sm">
                    Verifikasi
                </a>
            `;
        } else {
            aksi.innerHTML = `
                <button class="btn btn-secondary btn-sm" disabled>
                    Batas Panggilan Tercapai
                </button>

                <button class="btn btn-outline-danger btn-sm"
                    onclick="lewatiPasien('${id}')">
                    Lewati
                </button>
            `;
        }

        updateRingkasan();

        alert('Pasien berhasil dipanggil. Panggilan ke-' + jumlah);
    }

    function lewatiPasien(id) {

        const pasien = document.getElementById(id);

        pasien.dataset.status = 'dilewati';

        pasien.querySelector('.status-pasien').innerHTML =
            '<span class="badge bg-danger">Antrean Dilewati</span>';

        pasien.querySelector('td:last-child').innerHTML =
            '<span class="text-muted">Tidak ada aksi</span>';

        updateRingkasan();

        alert('Antrean pasien berhasil dilewati.');
    }

    function updateRingkasan() {

        const semuaPasien = document.querySelectorAll('tbody tr');

        let siap = 0;
        let dipanggil = 0;

        semuaPasien.forEach(function(pasien) {

            const status = pasien.querySelector('.status-pasien').textContent.trim();

            if (status === 'Siap Diserahkan' || status === 'Menunggu') {
                siap++;
            }

            if (status === 'Sedang Dipanggil') {
                dipanggil++;
            }

        });

        document.getElementById('jumlahSiap').textContent = siap;
        document.getElementById('jumlahDipanggil').textContent = dipanggil;
    }

</script>
@endsection
```