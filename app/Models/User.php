<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'login_id',
        'password',
        'role',
        'is_active',
        'avatar_path',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // ======================
    // RELASI PROFIL
    // ======================

    public function siswa()
    {
        return $this->hasOne(Siswa::class);
    }

    public function guru()
    {
        return $this->hasOne(Guru::class);
    }

    public function admin()
    {
        return $this->hasOne(Admin::class);
    }

    public function kepsek()
    {
        return $this->hasOne(Kepsek::class);
    }


    // ===========================================
    // 🔥 HELPER TAMBAHAN UNTUK PENILAIAN
    // ===========================================

    /**
     * Ambil kelas siswa (jika role = siswa)
     */
    public function kelasSiswa()
    {
        return $this->siswa ? strtoupper(trim($this->siswa->kelas)) : null;
    }

    /**
     * Guru-guru yang boleh dinilai siswa ini berdasarkan kelas.
     */
    public function guruUntukSiswa()
    {
        if (! $this->siswa) {
            return collect(); // bukan siswa
        }

        $kelas = strtoupper(trim($this->siswa->kelas));

        return Guru::whereJsonContains('kelas_yang_diampu', $kelas)->get();
    }
}
