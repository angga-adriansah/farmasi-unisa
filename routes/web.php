
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\VisitController;

// Farmasi routes
Route::prefix('farmasi')->name('farmasi.')->group(function () {

    Route::get('/', function () {
        return view('farmasi.home');
    })->name('home');

    Route::get('/antrean', function () {
        return view('farmasi.antrean');
    })->name('antrean');

    Route::get('/peracikan', function () {
        return view('farmasi.peracikan');
    })->name('peracikan');

    Route::get('/pemanggilan', function () {
        return view('farmasi.pemanggilan');
    })->name('pemanggilan');

    // Verifikasi dan Penyerahan
    Route::get('/verifikasi', function () {
        return view('farmasi.verifikasi');
    })->name('verifikasi');

});

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::get('/pendaftaran', [RegistrationController::class, 'create'])
    ->name('registration.create');

Route::post('/pendaftaran', [RegistrationController::class, 'store'])
    ->name('registration.store');

Route::get('/pasien', [PatientController::class, 'index'])
    ->name('patients.index');

Route::get('/pasien/{patient}', [PatientController::class, 'show'])
    ->name('patients.show');

Route::get('/kunjungan', [VisitController::class, 'index'])
    ->name('visits.index');

Route::get('/kunjungan/tambah', [VisitController::class, 'create'])
    ->name('visits.create');

Route::post('/kunjungan', [VisitController::class, 'store'])
    ->name('visits.store');
