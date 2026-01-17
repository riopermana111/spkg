<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KuesionerPertanyaan;
use App\Models\KuesionerJawaban;
use App\Models\Periode;
use Illuminate\Support\Facades\DB;

class KuesionerPertanyaanController extends Controller
{
    public function storeBulk(Request $request, Periode $periode)
    {
        // 1. Validasi
        $validated = $request->validate([
            'pertanyaan'   => ['required', 'array', 'min:5'],
            'pertanyaan.*' => ['nullable', 'string'], // boleh kosong, nanti kita filter
        ]);

        DB::transaction(function () use ($periode, $validated) {
            // 2. Hapus dulu semua pertanyaan lama untuk periode ini
            $periode->pertanyaan()->delete();

            // 3. Buat ulang berdasarkan daftar baru
            $urutan = 1;

            foreach ($validated['pertanyaan'] as $teks) {
                $teks = trim($teks);

                if ($teks === '') {
                    continue; // skip baris kosong
                }

                $periode->pertanyaan()->create([
                    'teks_pertanyaan' => $teks,
                    'urutan'          => $urutan++,
                ]);
            }

            // 4. Kalau setelah difilter ternyata kurang dari 5 → lempar error
            if ($urutan <= 5) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'pertanyaan' => ['Minimal harus ada 5 pertanyaan yang terisi.'],
                ]);
            }
        });

        return redirect()
            ->route('admin.periode.index')
            ->with('success', 'Kuesioner berhasil diperbarui.');
    }

    public function loadByPeriode($periodeId)
    {
        $pertanyaan = KuesionerPertanyaan::where('periode_id', $periodeId)
                        ->orderBy('urutan')
                        ->paginate(10);

        $total = KuesionerJawaban::where('periode_id', $periodeId)
                    ->distinct('siswa_id')
                    ->count('siswa_id');

        $periode = Periode::find($periodeId);

        return response()->json([
            'html' => view('admin.kuesioner.partials.table', [
                'pertanyaan' => $pertanyaan,
                'totalResponden' => $total,
                'periode'        => $periode, 
            ])->render(),
            'periode' => $periode,
            'totalResponden' => $total
        ]);
    }

    public function totalResponden($periodeId)
    {
        $total = KuesionerJawaban::where('periode_id', $periodeId)
                    ->distinct('siswa_id')
                    ->count('siswa_id');

        return response()->json([
            'total' => $total
        ]);
    }

}
