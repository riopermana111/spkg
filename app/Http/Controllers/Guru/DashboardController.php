<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Periode;
use App\Models\KuesionerJawaban;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $guru = $user->guru; // sesuaikan relasi di model User

        $periodes = Periode::orderBy('tanggal_mulai', 'desc')->get();

        $jawaban = KuesionerJawaban::with(['pertanyaan', 'siswa', 'periode'])
            ->where('guru_id', $guru->id ?? null)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('guru.dashboard', [
            'user'     => $user,
            'guru'     => $guru,
            'periodes' => $periodes,
            'jawaban'  => $jawaban,
        ]);
    }
}
