
@extends('layouts.farmasi')

@section('title', 'Dashboard Farmasi')
@section('page-title', 'Dashboard Farmasi')

@section('content')

<h4 class="mb-2">Selamat Datang di Farmasi Klinik UNISA</h4>

<p class="text-muted mb-4">
    Halaman utama untuk mengelola pelayanan resep dan penyerahan obat.
</p>

<div class="row g-3 mb-4">

    <!-- Antrean E-Resep -->
    <div class="col-md-6 col-lg-3">
        <a href="{{ route('farmasi.antrean') }}" class="text-decoration-none text-dark">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Antrean E-Resep</p>
                            <h3 class="mb-0">—</h3>
                        </div>
                        <i class="bi bi-receipt fs-2 text-primary"></i>
                    </div>
                    <small class="text-primary">Lihat antrean <i class="bi bi-arrow-right"></i></small>
                </div>
            </div>
        </a>
    </div>

    <!-- Dalam Peracikan -->
    <div class="col-md-6 col-lg-3">
        <a href="{{ route('farmasi.peracikan') }}" class="text-decoration-none text-dark">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Dalam Peracikan</p>
                            <h3 class="mb-0">—</h3>
                        </div>
                        <i class="bi bi-capsule-pill fs-2 text-warning"></i>
                    </div>
                    <small class="text-primary">Lihat peracikan <i class="bi bi-arrow-right"></i></small>
                </div>
            </div>
        </a>
    </div>

    <!-- Siap Diserahkan -->
    <div class="col-md-6 col-lg-3">
        <a href="{{ route('farmasi.pemanggilan') }}" class="text-decoration-none text-dark">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Siap Diserahkan</p>
                            <h3 class="mb-0">—</h3>
                        </div>
                        <i class="bi bi-check-circle fs-2 text-success"></i>
                    </div>
                    <small class="text-primary">Lihat antrean loket <i class="bi bi-arrow-right"></i></small>
                </div>
            </div>
        </a>
    </div>

    <!-- Sudah Diserahkan -->
    <div class="col-md-6 col-lg-3">
        <a href="{{ route('farmasi.verifikasi') }}" class="text-decoration-none text-dark">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Sudah Diserahkan</p>
                            <h3 class="mb-0">—</h3>
                        </div>
                        <i class="bi bi-box-seam fs-2 text-info"></i>
                    </div>
                    <small class="text-primary">Lihat penyerahan <i class="bi bi-arrow-right"></i></small>
                </div>
            </div>
        </a>
    </div>

</div>

<!-- Informasi Pelayanan -->
<div class="card border-0 shadow-sm">
    <div class="card-body">

        <h5 class="mb-3">Informasi Pelayanan</h5>

        <div class="alert alert-primary mb-3">
            <i class="bi bi-info-circle"></i>
            Selamat bekerja. Pastikan setiap resep diperiksa sebelum obat disiapkan dan diserahkan kepada pasien.
        </div>

        <div class="alert alert-warning mb-0">
            <i class="bi bi-exclamation-triangle"></i>
            Data ringkasan akan ditampilkan setelah sistem terintegrasi dengan database farmasi.
        </div>

    </div>
</div>

@endsection
