<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ===========================
        // 1. ADMIN
        // ===========================
        $adminUser = User::create([
            'name' => 'Super Admin',
            'login_id' => 'ADM001',   // admin bebas
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        Admin::create([
            'user_id' => $adminUser->id,
            'nama_lengkap' => 'Super Admin',
            'jabatan' => 'Administrator',
        ]);

        // ===========================
        // 2. KEPALA SEKOLAH
        // ===========================
        // $kepsekUser = User::create([
        //     'name' => 'Kepala Sekolah',
        //     'login_id' => '19791231202201',
        //     'role' => 'kepsek',
        //     'password' => Hash::make('password'),
        // ]);

        // Kepsek::create([
        //     'user_id' => $kepsekUser->id,
        //     'nama_lengkap' => 'Kepala Sekolah',
        //     'nip' => '19791231202201',
        //     'periode_jabatan' => '2024–2028',
        // ]);

        // ===========================
        // 3. GURU
        // ===========================
    //     $tanggalLahir = '1985-03-09';
    //     $passwordDefault = Carbon::parse($tanggalLahir)->format('dmY');

    //     $guruUser = User::create([
    //         'name'      => 'Budi Santoso',
    //         'login_id'  => '19850309202201',   // nip
    //         'role'      => 'guru',
    //         'password'  => Hash::make($passwordDefault),
    //     ]);

    //     // Buat data guru
    //     Guru::create([
    //         'user_id'                   => $guruUser->id,
    //         'nip'                       => '19850309202201',
    //         'nama_lengkap'              => 'Budi Santoso',
    //         'jenis_kelamin'             => 'L',
    //         'pengampu_mata_pelajaran'   => ['Matematika', 'Fisika'], // boleh lebih dari 1
    //         'alamat'                    => 'Jl. Merdeka No. 12',
    //         'tanggal_lahir'             => $tanggalLahir,
    //         'no_hp'                     => '081234567890',
    //     ]);

    //     // ===========================
    //     // 4. SISWA
    //     // ===========================
    //     $siswaUser = User::create([
    //         'name' => 'Rio Putra',
    //         'login_id' => '2200456',
    //         'role' => 'siswa',
    //         'password' => Hash::make('password'),
    //     ]);

    //     Siswa::create([
    //         'user_id' => $siswaUser->id,
    //         'nis' => '2200456',
    //         'nama_lengkap' => 'Rio Putra',
    //         'jenis_kelamin' => 'L',
    //         'kelas' => 'XII IPA 1',
    //     ]);
    }
}
