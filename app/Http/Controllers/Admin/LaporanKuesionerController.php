<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Periode;
use App\Models\Guru;
use App\Models\KuesionerJawaban;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Response;

class LaporanKuesionerController extends Controller
{
    /**
     * Halaman utama laporan kuesioner.
     * - Dropdown pilih periode
     * - Tabel rekap per guru
     */
    public function index(Request $request)
    {
        // Semua periode buat dropdown
        $periodeList = Periode::orderByDesc('tanggal_mulai')->get();

        // Pilih periode: dari query ?periode_id=..., kalau kosong pakai periode aktif,
        // kalau masih kosong pakai periode terbaru.
        $periodeDipilih = null;

        if ($request->filled('periode_id')) {
            $periodeDipilih = Periode::find($request->input('periode_id'));
        }

        if (!$periodeDipilih) {
            $periodeDipilih = Periode::where('is_aktif', true)
                ->orderByDesc('tanggal_mulai')
                ->first();
        }

        if (!$periodeDipilih) {
            $periodeDipilih = Periode::orderByDesc('tanggal_mulai')->first();
        }

        $rekapGuru = collect();
        $totalRespondenUnik = 0;

        if ($periodeDipilih) {
            // Total responden unik di periode ini (semua guru)
            $totalRespondenUnik = KuesionerJawaban::where('periode_id', $periodeDipilih->id)
                ->distinct('siswa_id')
                ->count('siswa_id');

            // Rekap per GURU: total responden unik per guru di periode ini
            $rekapGuru = KuesionerJawaban::select(
                    'guru_id',
                    DB::raw('COUNT(DISTINCT siswa_id) as total_responden'),
                    DB::raw('COUNT(*) as total_jawaban')
                )
                ->where('periode_id', $periodeDipilih->id)
                ->whereNotNull('guru_id')
                ->groupBy('guru_id')
                ->with('guru') // pastikan relasi guru() ada di model KuesionerJawaban
                ->get();
        }

        return view('admin.laporan.kuesioner', [
            'periodeList'        => $periodeList,
            'periodeDipilih'     => $periodeDipilih,
            'rekapGuru'          => $rekapGuru,
            'totalRespondenUnik' => $totalRespondenUnik,
        ]);
    }

    /**
     * Kalau mau pakai /laporan/kuesioner/{periode}
     * bisa diarahkan ke index() saja biar kode tidak dobel.
     */
    public function byPeriode(Request $request, Periode $periode)
    {
        $request->merge(['periode_id' => $periode->id]);
        return $this->index($request);
    }

    /**
     * Detail jawaban per guru (ANONIM)
     */
    public function detailGuru(Periode $periode, Guru $guru)
    {
        // Ambil semua jawaban untuk periode & guru ini
        $jawaban = KuesionerJawaban::with(['pertanyaan']) // siswa tidak perlu diambil namanya
            ->where('periode_id', $periode->id)
            ->where('guru_id', $guru->id)
            ->orderBy('pertanyaan_id')
            ->orderBy('siswa_id')
            ->get();

        // Buat label anonim per siswa_id: Siswa #1, #2, dst.
        $labelResponden = [];
        $counter = 1;

        foreach ($jawaban->pluck('siswa_id')->unique() as $siswaId) {
            $labelResponden[$siswaId] = 'Siswa #' . $counter++;
        }

        // Kelompokkan jawaban per pertanyaan
        $grouped = $jawaban->groupBy('pertanyaan_id');

        return view('admin.laporan.kuesioner_detail_guru', [
            'periode'        => $periode,
            'guru'           => $guru,
            'groupedJawaban' => $grouped,
            'labelResponden' => $labelResponden,
        ]);
    }

     public function exportRekap(Request $request): StreamedResponse
    {
        // cari periode yang dipakai (sama logika dengan index)
        $periode = null;

        if ($request->filled('periode_id')) {
            $periode = Periode::find($request->input('periode_id'));
        }

        if (!$periode) {
            $periode = Periode::where('is_aktif', true)
                ->orderByDesc('tanggal_mulai')
                ->first();
        }

        if (!$periode) {
            $periode = Periode::orderByDesc('tanggal_mulai')->first();
        }

        if (!$periode) {
            abort(404, 'Periode tidak ditemukan');
        }

        // data rekap sama seperti di index()
        $rekapGuru = KuesionerJawaban::select(
                'guru_id',
                DB::raw('COUNT(DISTINCT siswa_id) as total_responden'),
                DB::raw('COUNT(*) as total_jawaban')
            )
            ->where('periode_id', $periode->id)
            ->whereNotNull('guru_id')
            ->groupBy('guru_id')
            ->with('guru')
            ->get();

        $fileName = 'laporan-kuesioner-guru-' . str_replace(['/', ' '], '_', $periode->nama) . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$fileName\"",
        ];

        $callback = function () use ($rekapGuru, $periode) {
            $handle = fopen('php://output', 'w');

            // BOM biar Excel di Windows baca UTF-8 dengan benar
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            // Header CSV
            fputcsv($handle, ['Laporan Kuesioner Guru']);
            fputcsv($handle, ['Periode', $periode->nama]);
            fputcsv($handle, []); // baris kosong

            // Header tabel
            fputcsv($handle, ['No', 'Guru', 'Total Responden (Siswa)', 'Total Jawaban']);

            $no = 1;
            foreach ($rekapGuru as $row) {
                fputcsv($handle, [
                    $no++,
                    $row->guru->nama_lengkap ?? 'Tanpa guru',
                    $row->total_responden,
                    $row->total_jawaban,
                ]);
            }

            fclose($handle);
        };

        return Response::stream($callback, 200, $headers);
    }

    /**
     * Export detail jawaban per guru (ANONIM) dalam CSV.
     */
    public function exportDetailGuru(Periode $periode, Guru $guru): StreamedResponse
    {
        $jawaban = KuesionerJawaban::with(['pertanyaan', 'siswa'])
            ->where('periode_id', $periode->id)
            ->where('guru_id', $guru->id)
            ->orderBy('pertanyaan_id')
            ->orderBy('siswa_id')
            ->get();

        // bikin label anonim
        $labelResponden = [];
        $counter = 1;
        foreach ($jawaban->pluck('siswa_id')->unique() as $siswaId) {
            $labelResponden[$siswaId] = 'Siswa #' . $counter++;
        }

        $fileName = 'detail-kuesioner-'
            . str_replace(['/', ' '], '_', $periode->nama)
            . '-' . str_replace(' ', '_', $guru->nama_lengkap)
            . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$fileName\"",
        ];

        $callback = function () use ($jawaban, $periode, $guru, $labelResponden) {
            $handle = fopen('php://output', 'w');

            // BOM UTF-8
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($handle, ['Detail Jawaban Kuesioner Guru']);
            fputcsv($handle, ['Periode', $periode->nama]);
            fputcsv($handle, ['Guru', $guru->nama_lengkap]);
            fputcsv($handle, []); // baris kosong

            // Header tabel (tambah kolom NIS)
            fputcsv($handle, ['No', 'Pertanyaan', 'Responden (Anonim)', 'NISN', 'Kelas', 'Jawaban']);

            $no = 1;
            foreach ($jawaban as $j) {
                $kelas = $j->siswa->kelas ?? '-';
                $nis   = $j->siswa->nis   ?? '-';

                fputcsv($handle, [
                    $no++,
                    $j->pertanyaan->teks_pertanyaan ?? '-',
                    $labelResponden[$j->siswa_id] ?? 'Siswa ?',
                    $nis,
                    $kelas,
                    $j->jawaban_teks,
                ]);
            }

            fclose($handle);
        };

        return Response::stream($callback, 200, $headers);
    }
}
