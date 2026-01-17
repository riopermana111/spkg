<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Periode;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\KuesionerPertanyaan;
use App\Models\KuesionerJawaban;

class DummyKuesionerSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil guru & siswa yang sudah ada
        $guru  = Guru::take(10)->get();
        $siswa = Siswa::take(30)->get();

        if ($guru->isEmpty() || $siswa->isEmpty()) {
            $this->command?->warn('Guru atau Siswa masih kosong, seeder dilewati.');
            return;
        }

        // ============================
        // 1. AMBIL PERIODE YANG PUNYA PERTANYAAN
        // ============================
        // Kalau mau khusus 2024/2025 ganjil+genap:
        // $periodeModels = Periode::where('tahun_ajaran', '2024/2025')
        //     ->whereIn('semester', ['ganjil', 'genap'])
        //     ->whereHas('pertanyaan')
        //     ->get();

        // Versi umum: semua periode yang sudah ada kuesionernya
        $periodeModels = Periode::whereHas('pertanyaan')->get();

        if ($periodeModels->isEmpty()) {
            $this->command?->warn('Tidak ada periode yang memiliki pertanyaan kuesioner.');
            return;
        }

        // ============================
        // 2. JAWABAN DUMMY (TEKS)
        // ============================
        $jawabanContoh = [
            "Guru mengajar dengan jelas.",
            "Materi mudah dipahami.",
            "Butuh lebih banyak contoh soal.",
            "Guru sangat interaktif.",
            "Pembelajaran menyenangkan.",
            "Metode mengajarnya cukup baik.",
            "Tolong lebih pelan menjelaskan.",
            "Sangat memotivasi saya belajar.",
            "Kelasnya nyaman dan tidak membosankan.",
            "Penjelasan kadang terlalu cepat.",
        ];

        foreach ($periodeModels as $periode) {
            // ambil semua pertanyaan yang SUDAH kamu buat untuk periode ini
            $pertanyaan = KuesionerPertanyaan::where('periode_id', $periode->id)->get();

            if ($pertanyaan->isEmpty()) {
                // harusnya nggak kejadian karena sudah difilter whereHas,
                // tapi kita jaga-jaga aja
                $this->command?->warn("Periode ID {$periode->id} tidak punya pertanyaan, dilewati.");
                continue;
            }

            foreach ($siswa as $sw) {
                foreach ($pertanyaan as $pq) {

                    // kadang ada guru, kadang null (opsional)
                    $guruId = rand(0, 1) ? $guru->random()->id : null;

                    // firstOrCreate supaya kalau seeder dijalankan 2x, tidak dobel
                    KuesionerJawaban::firstOrCreate(
                        [
                            'periode_id'    => $periode->id,
                            'pertanyaan_id' => $pq->id,
                            'siswa_id'      => $sw->id,
                            'guru_id'       => $guruId,
                        ],
                        [
                            'jawaban_teks' => $jawabanContoh[array_rand($jawabanContoh)],
                        ]
                    );
                }
            }

            $this->command?->info("Jawaban dummy dibuat untuk periode: {$periode->nama}");
        }

        $this->command?->info('Dummy jawaban kuesioner berdasarkan pertanyaan yang sudah ada berhasil ditambahkan.');
    }
}
