<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Guru;

class GuruDummySeeder extends Seeder
{
    public function run(): void
    {
        $firstNames = [
            "Budi", "Andi", "Rio", "Tono", "Rama", "Dimas", "Iqbal", "Aldo", "Rizki", "Yoga",
            "Siti", "Aulia", "Nisa", "Nadia", "Rani", "Dewi", "Putri", "Lina", "Tika", "Maya"
        ];

        $lastNames = [
            "Saputra", "Pratama", "Wijaya", "Nugroho", "Santoso", "Maulana", "Firmansyah",
            "Rahmawati", "Putri", "Lestari", "Siregar", "Hutabarat"
        ];

        $mapels = [
            'Matematika',
            'Bahasa Indonesia',
            'Bahasa Inggris',
            'IPA',
            'IPS',
            'PPKn',
            'PJOK',
            'Seni Budaya',
            'Informatika',
        ];

        // Kelas SMP: VII–IX, sub kelas 1–3
        $tingkat  = ['VII', 'VIII', 'IX'];
        $subKelas = ['1', '2', '3'];

        // Semua kombinasi kelas possible
        $allKelas = [];
        foreach ($tingkat as $t) {
            foreach ($subKelas as $s) {
                $allKelas[] = $t . ' ' . $s;   // contoh: "VII 1"
            }
        }

        for ($i = 1; $i <= 10; $i++) {

            // NIP unik
            $nip = '1980' . str_pad($i, 6, '0', STR_PAD_LEFT);

            // Nama lengkap
            $nama = $firstNames[array_rand($firstNames)] . " " . $lastNames[array_rand($lastNames)];

            // Pilih 3 kelas berbeda untuk guru ini
            $kelasPool = $allKelas;
            shuffle($kelasPool);
            $kelasDipilih = array_slice($kelasPool, 0, 3); // minimal & pasti 3 kelas

            // Bisa juga kalau mau random 3–5 kelas:
            // $jumlahKelas = rand(3, count($allKelas));
            // $kelasDipilih = array_slice($kelasPool, 0, $jumlahKelas);

            // 1. Buat akun user guru
            $user = User::create([
                'name'     => $nama,
                'login_id' => $nip,
                'role'     => 'guru',
                'password' => Hash::make('password'), // default
            ]);

            // 2. Simpan data guru
            Guru::create([
                'user_id'                 => $user->id,
                'nip'                     => $nip,
                'nama_lengkap'            => $nama,
                'tanggal_lahir'           => fake()->date('Y-m-d', '1985-01-01'),
                'alamat'                  => fake()->address(),
                'jenis_kelamin'           => rand(0, 1) ? 'L' : 'P',
                'no_hp'                   => fake()->phoneNumber(),
                'pengampu_mata_pelajaran' => [
                    $mapels[array_rand($mapels)],
                ],
                'kelas_yang_diampu'       => $kelasDipilih,   // ← ini minimal 3 kelas
            ]);
        }
    }
}
