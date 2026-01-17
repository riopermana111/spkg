<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// Model (sesuaikan dengan skema kamu)
use App\Models\Periode;
use App\Models\KuesionerJawaban;

class GuruPenilaianController extends Controller
{
    /**
     * Halaman utama penilaian guru (role guru)
     */
    public function index(Request $request)
    {
        $guru = Auth::user()->guru ?? null;

        if (!$guru) {
            abort(403, 'Akses ditolak. Data guru tidak ditemukan.');
        }

        // Ambil semua periode (untuk dropdown filter)
        $periodes = Periode::orderBy('tanggal_mulai', 'desc')->get();

        // Periode yang ditandai aktif oleh admin (bisa null)
        $activePeriode = $periodes->firstWhere('is_aktif', 1);

        // Label untuk kartu "Informasi Periode Aktif"
        $activePeriodeLabel = $activePeriode
            ? $activePeriode->nama
            : 'Belum ada periode aktif';

        // Ambil periode dari request (jika dipilih di dropdown)
        $periodeId = $request->get('periode');

        // Kalau tidak ada di request → pakai periode aktif (kalau ada)
        if (!$periodeId && $activePeriode) {
            $periodeId = $activePeriode->id;
        }

        // Query jawaban untuk guru ini + periode yang dipilih/aktif (kalau ada)
        $jawaban = KuesionerJawaban::with(['pertanyaan', 'siswa', 'periode'])
            ->where('guru_id', $guru->id)
            ->when($periodeId, fn ($q) => $q->where('periode_id', $periodeId))
            ->orderBy('created_at', 'desc')
            ->get();

        return view('guru.penilaian.index', [
            'periodes'           => $periodes,
            'jawaban'            => $jawaban,
            'periodeDipilih'     => $periodeId,
            'activePeriode'      => $activePeriode,
            'activePeriodeLabel' => $activePeriodeLabel,
        ]);
    }
}
