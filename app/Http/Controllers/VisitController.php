<?php

namespace App\Http\Controllers;

use App\Models\Visit;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VisitController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $visits = Visit::with('patient')
            ->when($search, function ($query, $search) {
                $query->whereHas('patient', function ($patientQuery) use ($search) {
                    $patientQuery->where('full_name', 'like', "%{$search}%")
                        ->orWhere('nik', 'like', "%{$search}%");
                });
            })
            ->when($status, function ($query, $status) {
                $query->where('registration_status', $status);
            })
            ->orderByDesc('visit_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('visits.index', compact(
            'visits',
            'search',
            'status'
        ));
    }

    public function create()
    {
        $patients = Patient::orderBy('full_name')->get();

        return view('visits.create', compact('patients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'visit_date' => 'required|date',
            'service_destination' => 'required|string|max:255',
            'complaint' => 'nullable|string',
        ], [
            'patient_id.required' => 'Pasien wajib dipilih.',
            'patient_id.exists' => 'Data pasien tidak ditemukan.',
            'visit_date.required' => 'Tanggal kunjungan wajib diisi.',
            'service_destination.required' => 'Tujuan layanan wajib diisi.',
        ]);

        DB::transaction(function () use ($validated) {
            $validated['registration_status'] = 'terdaftar';

            // Simpan kunjungan terlebih dahulu agar mendapatkan ID otomatis.
            $visit = Visit::create($validated);

            // Buat ID Kunjungan berdasarkan tahun kunjungan dan ID database.
            $year = $visit->visit_date->format('Y');

            $visit->id_kunjungan = 'KJ-' . $year . '-' . str_pad(
                $visit->id,
                6,
                '0',
                STR_PAD_LEFT
            );

            $visit->save();
        });

        return redirect()
            ->route('visits.index')
            ->with('success', 'Kunjungan pasien berhasil ditambahkan!');
    }
}