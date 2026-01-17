<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Periode;
use App\Models\KuesionerJawaban;

class DashboardController extends Controller
{
    public function index()
    {
        $user  = Auth::user();
        $siswa = $user->siswa; // pastikan relasi 'siswa' ada di model User

        if (!$siswa) {
            abort(403, 'Data siswa tidak ditemukan.');
        }

        // Ambil semua periode (buat info kalau perlu)
        $periodes = Periode::orderBy('tanggal_mulai', 'desc')->get();

        // Periode aktif (is_aktif = true)
        $activePeriode = Periode::where('is_aktif', true)
            ->orderByDesc('tanggal_mulai')
            ->first();

        // Semua jawaban milik siswa ini
        $jawabanQuery = KuesionerJawaban::with(['periode', 'guru'])
            ->where('siswa_id', $siswa->id);

        // Jawaban di periode aktif saja
        $jawabanPeriodeAktif = collect();
        if ($activePeriode) {
            $jawabanPeriodeAktif = (clone $jawabanQuery)
                ->where('periode_id', $activePeriode->id)
                ->get();
        }

        // Statistik
        $totalGuruDinilaiAktif = $jawabanPeriodeAktif->pluck('guru_id')->filter()->unique()->count();
        $totalJawabanAktif     = $jawabanPeriodeAktif->count();
        $totalPeriodePernahIsi = $jawabanQuery->pluck('periode_id')->unique()->count();

        // Jawaban terbaru (global, semua periode)
        $recentAnswers = (clone $jawabanQuery)
            ->orderByDesc('created_at')
            ->take(3)
            ->get();

        return view('siswa.dashboard', [
            'user'                  => $user,
            'siswa'                 => $siswa,
            'periodes'              => $periodes,
            'activePeriode'         => $activePeriode,
            'jawabanPeriodeAktif'   => $jawabanPeriodeAktif,
            'totalGuruDinilaiAktif' => $totalGuruDinilaiAktif,
            'totalJawabanAktif'     => $totalJawabanAktif,
            'totalPeriodePernahIsi' => $totalPeriodePernahIsi,
            'recentAnswers'         => $recentAnswers,
        ]);
    }
}
