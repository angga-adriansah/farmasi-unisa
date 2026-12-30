<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    // Menampilkan form pendaftaran pasien
    public function create()
    {
        return view('registration.create');
    }

    // Menyimpan data pasien ke database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nik' => 'required|string|digits:16|unique:patients,nik',
            'full_name' => 'required|string|max:255',
            'birth_date' => 'nullable|date|before_or_equal:today',
            'gender' => 'nullable|in:L,P',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'emergency_phone' => 'nullable|string|max:20',
            'patient_category' => 'required|in:umum,bpjs,civitas',
            'occupation_status' => 'nullable|string|max:255',
        ], [
            'nik.required' => 'NIK wajib diisi.',
            'nik.digits' => 'NIK harus terdiri dari 16 digit.',
            'nik.unique' => 'NIK sudah terdaftar. Silakan cari data pasien tersebut.',
            'full_name.required' => 'Nama lengkap wajib diisi.',
            'birth_date.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',
        ]);

        Patient::create($validated);

        return redirect()
            ->route('registration.create')
            ->with('success', 'Data pasien berhasil didaftarkan!');
    }
}
