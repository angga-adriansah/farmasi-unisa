<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Visit;
use App\Models\Assessment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Menghitung total seluruh pasien
        $totalPatients = Patient::count();

        // Menghitung kunjungan hari ini
        $todayVisits = Visit::whereDate('visit_date', today())->count();

        // Menghitung kunjungan yang masih terdaftar
        $registeredVisits = Visit::where(
            'registration_status',
            'terdaftar'
        )->count();

        // Menghitung total pemeriksaan
        $totalAssessments = Assessment::count();

        // Mengambil 5 kunjungan terbaru beserta data pasien
        $latestVisits = Visit::with('patient')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'totalPatients',
            'todayVisits',
            'registeredVisits',
            'totalAssessments',
            'latestVisits'
        ));
    }
}
