<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Siswa;

class SiswaDummySeeder extends Seeder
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

        $tingkat = ["VII", "VIII", "IX"];
        $subKelas = ["1", "2", "3"]; // ini yang benar

        for ($i = 1; $i <= 100; $i++) {

            // Generate nama lengkap
            $nama = $firstNames[array_rand($firstNames)] . " " . $lastNames[array_rand($lastNames)];

            // Generate kelas: VII A / VIII C / IX B
            $kelas = $tingkat[array_rand($tingkat)]
                    . " "
                    . $subKelas[array_rand($subKelas)];

            // Generate NIS unik
            $nis = "22" . str_pad($i, 5, "0", STR_PAD_LEFT);

            // Buat user
            $user = User::create([
                'name'      => $nama,
                'login_id'  => $nis,
                'role'      => 'siswa',
                'password'  => Hash::make('password'), // default password
            ]);

            // Buat data siswa
            Siswa::create([
                'user_id'       => $user->id,
                'nis'           => $nis,
                'nama_lengkap'  => $nama,
                'jenis_kelamin' => rand(0,1) ? 'L' : 'P',
                'kelas'         => $kelas,
                'alamat'        => '-',
                'tanggal_lahir' => fake()->date('Y-m-d', '2010-01-01'),
                'no_hp'         => null,
            ]);
        }
    }
}
