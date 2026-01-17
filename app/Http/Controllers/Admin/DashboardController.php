<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Periode;
use App\Models\KuesionerJawaban;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSiswa = Siswa::count();
        $totalGuru  = Guru::count();

        // Periode aktif (kalau ada)
        $periodeAktif = Periode::where('is_aktif', true)
            ->orderByDesc('tanggal_mulai')
            ->first();

        // Rekap penilaian kuesioner
        $totalJawabanKuesioner = KuesionerJawaban::count();                 // semua jawaban
        $totalRespondenUnik    = KuesionerJawaban::distinct('siswa_id')     // siswa unik
            ->count('siswa_id');

        return view('admin.dashboard', [
            'totalSiswa'            => $totalSiswa,
            'totalGuru'             => $totalGuru,
            'periodeAktif'          => $periodeAktif,
            'totalJawabanKuesioner' => $totalJawabanKuesioner,
            'totalRespondenUnik'    => $totalRespondenUnik,
        ]);
    }
}
