<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\Periode;
use App\Models\Guru;
use App\Models\KuesionerJawaban;
use App\Models\KuesionerPertanyaan;

class SiswaPenilaianController extends Controller
{
    // Halaman daftar guru + status penilaian untuk periode aktif
    public function index(Request $request)
    {
        $user  = Auth::user();
        $siswa = $user->siswa;

        if (! $siswa) {
            abort(403, 'Data siswa tidak ditemukan.');
        }

        // semua periode (kalau mau dipakai buat info / riwayat)
        $periodes = Periode::orderBy('tanggal_mulai', 'desc')->get();

        // pilih periode yang aktif saja
        $selectedPeriode = $periodes->firstWhere('is_aktif', 1);

        // normalisasi kelas siswa (misal: "vii a" → "VII A")
        $kelasSiswa = $siswa->kelas ? strtoupper(trim($siswa->kelas)) : null;

        // ambil guru yang mengajar di kelas siswa (berdasarkan JSON kelas_yang_diampu)
        $gurusQuery = Guru::query()->orderBy('nama_lengkap');

        if ($kelasSiswa) {
            $gurusQuery->whereJsonContains('kelas_yang_diampu', $kelasSiswa);
        } else {
            // kalau siswa belum punya kelas → jangan kasih guru sama sekali
            $gurusQuery->whereRaw('1 = 0');
        }

        $gurus = $gurusQuery->get();

        if (! $selectedPeriode) {
            // tidak ada periode aktif → kirim data kosong untuk pertanyaan & jawaban
            return view('siswa.penilaian.index', [
                'user'            => $user,
                'siswa'           => $siswa,
                'periodes'        => $periodes,
                'selectedPeriode' => null,
                'pertanyaans'     => collect(),
                'gurus'           => $gurus,
                'jawabanPeriode'  => collect(),
            ]);
        }

        // kalau ADA periode aktif
        $pertanyaans = KuesionerPertanyaan::where('periode_id', $selectedPeriode->id)
            ->orderBy('urutan')
            ->get();

        $jawabanPeriode = KuesionerJawaban::where('siswa_id', $siswa->id)
            ->where('periode_id', $selectedPeriode->id)
            ->get();

        return view('siswa.penilaian.index', [
            'user'            => $user,
            'siswa'           => $siswa,
            'periodes'        => $periodes,
            'selectedPeriode' => $selectedPeriode,
            'pertanyaans'     => $pertanyaans,
            'gurus'           => $gurus,
            'jawabanPeriode'  => $jawabanPeriode,
        ]);
    }

    // Halaman riwayat penilaian (semua periode)
    public function riwayat()
    {
        $user  = Auth::user();
        $siswa = $user->siswa;

        if (! $siswa) {
            abort(403, 'Data siswa tidak ditemukan.');
        }

        $jawaban = KuesionerJawaban::with(['periode', 'guru'])
            ->where('siswa_id', $siswa->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $grouped = $jawaban->groupBy('periode_id');

        return view('siswa.penilaian.riwayat', [
            'user'         => $user,
            'siswa'        => $siswa,
            'groupedJawab' => $grouped,
        ]);
    }

    public function store(Request $request)
    {
        $user  = Auth::user();
        $siswa = $user->siswa;

        if (! $siswa) {
            abort(403, 'Data siswa tidak ditemukan.');
        }

        // 1. Validasi struktur dasar
        $validator = Validator::make($request->all(), [
            'periode_id' => ['required', 'exists:periode,id'],
            'guru_id'    => ['required', 'exists:guru,id'],
            'jawaban'    => ['required', 'array'],
            'jawaban.*'  => ['nullable', 'string', 'max:2000'],
        ]);

        // 1a. Validasi: periode harus aktif
        $validator->after(function ($validator) use ($request) {
            $periode = Periode::find($request->input('periode_id'));

            if (! $periode || ! $periode->is_aktif) {
                $validator->errors()->add('periode_id', 'Periode penilaian tidak aktif.');
            }
        });

        // 1b. Validasi: guru harus memang mengajar di kelas siswa
        $validator->after(function ($validator) use ($request, $siswa) {
            $guruId = $request->input('guru_id');

            if (! $guruId) {
                return;
            }

            $kelasSiswa = $siswa->kelas ? strtoupper(trim($siswa->kelas)) : null;

            if (! $kelasSiswa) {
                $validator->errors()->add('guru_id', 'Kelas Anda belum diatur, sehingga tidak dapat menilai guru.');
                return;
            }

            $guruValid = Guru::where('id', $guruId)
                ->whereJsonContains('kelas_yang_diampu', $kelasSiswa)
                ->exists();

            if (! $guruValid) {
                $validator->errors()->add('guru_id', 'Anda tidak diizinkan menilai guru yang tidak mengajar di kelas Anda.');
            }
        });

        // 2. Validasi tambahan: badword + link + kode/tag
        $validator->after(function ($validator) use ($request) {
            $jawaban      = $request->input('jawaban', []);
            $cleanJawaban = $jawaban;

            foreach ($jawaban as $pertanyaanId => $teks) {
                if ($teks === null) {
                    continue;
                }

                $hasError = false;

                // 2a. Cek kata terlarang
                if ($this->containsBadword($teks)) {
                    $validator->errors()->add(
                        "jawaban.$pertanyaanId",
                        'Terdapat kata yang tidak boleh digunakan dalam jawaban ini. Silakan gunakan bahasa yang lebih sopan.'
                    );

                    $cleanJawaban[$pertanyaanId] = '';
                    $hasError = true;
                }

                // 2b. Cek link
                if (! $hasError && $this->containsForbiddenLink($teks)) {
                    $validator->errors()->add(
                        "jawaban.$pertanyaanId",
                        'Link atau alamat situs tidak diperbolehkan dalam jawaban.'
                    );

                    $cleanJawaban[$pertanyaanId] = '';
                    $hasError = true;
                }

                // 2c. Cek kode / tag HTML / CSS / JS / PHP
                if (! $hasError && $this->containsForbiddenCode($teks)) {
                    $validator->errors()->add(
                        "jawaban.$pertanyaanId",
                        'Kode atau tag HTML/CSS/JavaScript/PHP tidak diperbolehkan dalam jawaban.'
                    );

                    $cleanJawaban[$pertanyaanId] = '';
                }
            }

            $data            = $request->all();
            $data['jawaban'] = $cleanJawaban;
            $validator->setData($data);
        });

        // 3. Kalau ada error → balik ke form
        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput($validator->getData());
        }

        // 4. Lanjut simpan seperti sebelumnya...
        $validated = $validator->validated();

        $periodeId = $validated['periode_id'];
        $guruId    = $validated['guru_id'];
        $jawaban   = $validated['jawaban'];

        $pertanyaanIds = KuesionerPertanyaan::where('periode_id', $periodeId)
            ->pluck('id')
            ->toArray();

        $savedCount = 0;

        foreach ($jawaban as $pertanyaanId => $teks) {
            if (! in_array($pertanyaanId, $pertanyaanIds)) {
                continue;
            }

            if ($teks === null || trim($teks) === '') {
                continue;
            }

            KuesionerJawaban::updateOrCreate(
                [
                    'periode_id'    => $periodeId,
                    'pertanyaan_id' => $pertanyaanId,
                    'siswa_id'      => $siswa->id,
                    'guru_id'       => $guruId,
                ],
                [
                    'jawaban_teks'  => $teks,
                ]
            );

            $savedCount++;
        }

        if ($savedCount === 0) {
            return back()
                ->withInput($validated)
                ->with('error', 'Kamu belum mengisi jawaban yang valid. Pastikan tidak menggunakan kata-kata yang tidak pantas dan isi minimal satu jawaban.');
        }

        return redirect()
            ->route('siswa.penilaian.index')
            ->with('success', 'Terima kasih, penilaianmu untuk guru tersebut sudah tersimpan.');
    }

    // ==== fungsi helper badword / link / code tetap sama ====

    private function normalizeBadwordText(string $text): string
    {
        // ... (ISI SAMA SEPERTI PUNYAMU TADI)
        // jangan diubah
        $text = mb_strtolower($text, 'UTF-8');
        $text = preg_replace('/[.\-_*,\/\\\\|~]+/u', ' ', $text);

        $map = [
            '4' => 'a', '@' => 'a', 'à' => 'a', 'á' => 'a', 'ä' => 'a', 'â' => 'a', 'ã' => 'a',
            '1' => 'i', '!' => 'i', 'í' => 'i', 'ì' => 'i', 'ï' => 'i', 'î' => 'i',
            '3' => 'e', 'é' => 'e', 'è' => 'e', 'ë' => 'e', 'ê' => 'e',
            '0' => 'o', 'ò' => 'o', 'ó' => 'o', 'ö' => 'o', 'õ' => 'o', 'ô' => 'o',
            'ü' => 'u', 'ú' => 'u', 'ù' => 'u', 'û' => 'u',
            '5' => 's', '$' => 's',
            '7' => 't',
            '9' => 'g',
        ];
        $text = strtr($text, $map);
        $text = preg_replace('/(.)\1+/u', '$1', $text);
        $text = preg_replace('/[^a-z0-9\s]/u', ' ', $text);
        $text = preg_replace('/\s+/u', ' ', $text);
        return trim($text);
    }

    private function containsForbiddenLink(string $text): bool
    {
        $lower = mb_strtolower($text, 'UTF-8');

        if (preg_match('~https?://~i', $lower)) return true;
        if (preg_match('~www\.[a-z0-9\-]+\.~i', $lower)) return true;

        $suspiciousDomains = [
            '.com','.net','.org','.io','.id','.co','.biz','.info',
            't.me','wa.me','bit.ly','s.id','tinyurl','discord.gg',
        ];

        foreach ($suspiciousDomains as $d) {
            if (mb_stripos($lower, $d, 0, 'UTF-8') !== false) {
                return true;
            }
        }

        return false;
    }

    private function containsBadword(string $text): bool
    {
        $normalized        = $this->normalizeBadwordText($text);
        $normalizedNoSpace = str_replace(' ', '', $normalized);

        if ($normalized === '') {
            return false;
        }

        $words   = explode(' ', $normalized);
        $badList = config('badwords.words', []);

        foreach ($badList as $bad) {
            $bad = $this->normalizeBadwordText($bad);
            if ($bad === '') {
                continue;
            }

            if (in_array($bad, $words, true)) {
                return true;
            }

            if ($normalizedNoSpace === $bad) {
                return true;
            }

            if (str_replace(' ', '', $normalized) === $bad) {
                return true;
            }
        }

        return false;
    }

    private function containsForbiddenCode(string $text): bool
    {
        $lower = mb_strtolower($text, 'UTF-8');

        if (preg_match('~</?\s*(script|style|iframe|img|video|audio|link|meta|object|embed|svg|canvas|form|input|button|textarea|select|option|a|div|span|p|html|head|body)\b[^>]*>~i', $text)) {
            return true;
        }

        if (preg_match('~</?\s*[a-z][a-z0-9\-]*\s*[^>]*>~i', $text)) {
            return true;
        }

        if (strpos($text, '<') !== false || strpos($text, '>') !== false) {
            return true;
        }

        $codePatterns = [
            'function ', '=>', 'console.log', 'document.queryselector', 'window.location',
            '<?php', '<?=',
            'var ', 'let ', 'const ',
            '/*', '*/', '//',
            '{', '}', 
            'body{', 'html{', 'script(', 'alert(',
        ];

        foreach ($codePatterns as $pattern) {
            if (mb_stripos($lower, $pattern, 0, 'UTF-8') !== false) {
                return true;
            }
        }

        return false;
    }
}
