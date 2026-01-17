<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Periode;
use App\Models\KuesionerJawaban;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;

class PeriodeController extends Controller
{
    // public function index()
    // {
    //     // List semua periode (sidebar kiri / dropdown)
    //     $periode = Periode::orderByDesc('tanggal_mulai')->paginate(10);

    //     // Ambil periode aktif
    //     $periodeAktif = Periode::where('is_aktif', true)
    //         ->orderByDesc('tanggal_mulai')
    //         ->first();

    //     if ($periodeAktif) {
    //         // PENTING: pakai relasi + paginate → biar ada firstItem(), lastItem(), dst.
    //         $pertanyaan = $periodeAktif->pertanyaan()
    //             ->orderBy('urutan')
    //             ->paginate(10, ['*'], 'pertanyaan_page');

    //         $totalResponden = KuesionerJawaban::where('periode_id', $periodeAktif->id)
    //             ->distinct('siswa_id')
    //             ->count('siswa_id');
    //     } else {
    //         // Kalau belum ada periode aktif, tetap kirim paginator kosong
    //         $pertanyaan = new LengthAwarePaginator([], 0, 10, 1, [
    //             'path'     => url()->current(),
    //             'pageName' => 'pertanyaan_page',
    //         ]);

    //         $totalResponden = 0;
    //     }

    //     return view('admin.periode.index', [
    //         'periode'        => $periode,
    //         'periodeAktif'   => $periodeAktif,
    //         'pertanyaan'     => $pertanyaan,
    //         'totalResponden' => $totalResponden,
    //     ]);
    // }
    public function index()
    {
        // Sinkronkan dulu kolom is_aktif berdasarkan tanggal hari ini
        Periode::syncIsAktifByTanggal();

        // List semua periode (tabel)
        $periode = Periode::orderByDesc('tanggal_mulai')->paginate(10);

        // Ambil periode aktif dari kolom is_aktif (yang sudah disinkron)
        $periodeAktif = Periode::where('is_aktif', true)
            ->orderByDesc('tanggal_mulai')
            ->first();

        if ($periodeAktif) {
            $pertanyaan = $periodeAktif->pertanyaan()
                ->orderBy('urutan')
                ->paginate(10, ['*'], 'pertanyaan_page');

            $totalResponden = KuesionerJawaban::where('periode_id', $periodeAktif->id)
                ->distinct('siswa_id')
                ->count('siswa_id');
        } else {
            $pertanyaan = new LengthAwarePaginator([], 0, 10, 1, [
                'path'     => url()->current(),
                'pageName' => 'pertanyaan_page',
            ]);

            $totalResponden = 0;
        }

        return view('admin.periode.index', [
            'periode'        => $periode,
            'periodeAktif'   => $periodeAktif,
            'pertanyaan'     => $pertanyaan,
            'totalResponden' => $totalResponden,
        ]);
    }

    public function search(Request $request)
    {
        $perPage  = $request->integer('per_page', 10);
        $search   = $request->input('search');
        $semester = $request->input('semester');

        $query = Periode::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                ->orWhere('tahun_ajaran', 'like', "%{$search}%");
            });
        }

        if ($semester) {
            $query->where('semester', $semester);
        }

        $periode = $query
            ->orderByDesc('tanggal_mulai')
            ->paginate($perPage);

        return view('admin.periode.partials.table', compact('periode'))->render();
    }


    public function store(Request $request)
    {
        // 1. Validasi dasar
        $validated = $request->validate([
            'nama'             => ['nullable', 'string', 'max:255'],
            'tahun_ajaran'     => ['required', 'string', 'max:50'],
            'semester'         => ['required', 'in:ganjil,genap'],
            'tanggal_mulai'    => ['nullable', 'date'],
            'tanggal_selesai'  => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'is_aktif'         => ['nullable', 'boolean'],
            'pertanyaan'       => ['required', 'array', 'min:5'],
            'pertanyaan.*'     => ['required', 'string'],
        ]);

        // normalisasi tahun ajaran biar konsisten
        $validated['tahun_ajaran'] = Str::upper(trim($validated['tahun_ajaran'])); // 👈

        // Cek apakah kombinasi tahun_ajaran + semester sudah ada
        $periodeSudahAda = Periode::where('tahun_ajaran', $validated['tahun_ajaran'])
            ->where('semester', $validated['semester'])
            ->exists(); // 👈

        if ($periodeSudahAda) {
            // kirim error ke form + data lama
            return back()
                ->withErrors(['periode' => 'Periode sudah dibuat.']) // 👈 key: "periode"
                ->withInput();
        }

        $namaPeriode = ($validated['nama'] ?? null)
            ?: ($validated['tahun_ajaran'].' '.Str::ucfirst($validated['semester']));

        DB::transaction(function () use ($request, $validated, $namaPeriode) {

            if ($request->boolean('is_aktif')) {
                Periode::where('is_aktif', true)->update(['is_aktif' => false]);
            }

            $periode = Periode::create([
                'nama'            => $namaPeriode,
                'tahun_ajaran'    => $validated['tahun_ajaran'],
                'semester'        => $validated['semester'],
                'tanggal_mulai'   => $validated['tanggal_mulai'] ?? null,
                'tanggal_selesai' => $validated['tanggal_selesai'] ?? null,
                'is_aktif'        => $request->boolean('is_aktif'),
            ]);

            if ($request->input('with_kuesioner') == 1) {
                foreach ($validated['pertanyaan'] as $i => $teks) {
                    $periode->pertanyaan()->create([
                        'teks_pertanyaan' => $teks,
                        'urutan'          => $i + 1,
                    ]);
                }
            }
        });

        return redirect()
            ->route('admin.periode.index')
            ->with('success', 'Periode & kuesioner berhasil dibuat.');
    }


    public function update(Request $request, Periode $periode)
    {
        $data = $request->validate([
            'tahun_ajaran'   => ['required', 'string', 'max:20'],
            'semester'       => ['required', 'in:ganjil,genap'],
            'tanggal_mulai'  => ['nullable', 'date'],
            'tanggal_selesai'=> ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'is_aktif'       => ['nullable', 'boolean'],
        ]);

        $data['tahun_ajaran'] = Str::upper(trim($data['tahun_ajaran']));
        $data['nama']         = $data['tahun_ajaran'].' '.Str::ucfirst($data['semester']);
        $isAktif              = !empty($data['is_aktif']);
        $data['is_aktif']     = $isAktif;

        // ❗ Cek duplikat periode (kecuali dirinya sendiri)
        $periodeSudahAda = Periode::where('tahun_ajaran', $data['tahun_ajaran'])
            ->where('semester', $data['semester'])
            ->where('id', '!=', $periode->id)
            ->exists();

        if ($periodeSudahAda) {
            return back()
                ->withErrors(['periode' => 'Periode sudah dibuat.']) // 👈 sama seperti store()
                ->withInput();
        }

        try {
            DB::transaction(function () use ($data, $periode, $isAktif) {

                if ($isAktif) {
                    Periode::where('id', '!=', $periode->id)
                        ->where('is_aktif', true)
                        ->update(['is_aktif' => false]);
                }

                $periode->update($data);
            });

            return redirect()
                ->route('admin.periode.index')
                ->with('success', 'Periode berhasil diperbarui.');
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.periode.index')
                ->with('error', 'Terjadi kesalahan saat mengupdate periode.');
        }
    }


    public function destroy(Periode $periode)
    {
        try {
            $periode->delete();

            return redirect()
                ->route('admin.periode.index')
                ->with('success', 'Periode berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.periode.index')
                ->with('error', 'Terjadi kesalahan saat menghapus periode.');
        }
    }

    public function kuesioner(Request $request, Periode $periode)
    {
        try {
            $perPage = $request->integer('per_page', 10);
            $search  = $request->input('search');

            $query = $periode->pertanyaan()->orderBy('urutan');

            if ($search) {
                $query->where('teks_pertanyaan', 'like', "%{$search}%");
            }

            $pertanyaan = $query->paginate($perPage, ['*'], 'pertanyaan_page');

            $totalResponden = KuesionerJawaban::where('periode_id', $periode->id)
                ->distinct('siswa_id')
                ->count('siswa_id');

            // HTML untuk tabel kuesioner (partial yang sudah kamu buat)
            $html = view('admin.kuesioner.partials.table', [
                'pertanyaan'     => $pertanyaan,
                'totalResponden' => $totalResponden,
                // kalau di partial butuh $periodeAktif / $periode, kirim di sini
                'periodeAktif'   => $periode,   // optional, tergantung blade-mu
            ])->render();

            return response()->json([
                'html'           => $html,
                'periode'        => [
                    'id'           => $periode->id,
                    'nama'         => $periode->nama,
                    'tahun_ajaran' => $periode->tahun_ajaran,
                    'semester'     => $periode->semester,
                ],
                'totalResponden' => $totalResponden,
            ]);
        } catch (\Throwable $e) {
            // sementara: biar gampang debug kalau masih error
            report($e);

            return response()->json([
                'message' => 'Gagal memuat data kuesioner',
            ], 500);
        }
    }

    public function respondenTotal(Periode $periode)
    {
        $total = KuesionerJawaban::where('periode_id', $periode->id)
            ->distinct('siswa_id')
            ->count('siswa_id');

        return response()->json([
            'total' => $total,
        ]);
    }
}
