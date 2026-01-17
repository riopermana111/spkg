<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    use HasFactory;

    // karena nama tabel: guru (bukan gurus)
    protected $table = 'guru';

    protected $fillable = [
        'user_id',
        'nip',
        'nama_lengkap',
        'jenis_kelamin',
        'alamat',
        'tanggal_lahir',
        'no_hp',
        'pengampu_mata_pelajaran', // JSON array
        'kelas_yang_diampu',
    ];

    protected $casts = [
        'pengampu_mata_pelajaran' => 'array',
        'kelas_yang_diampu' => 'array',
        'tanggal_lahir' => 'date', // biar otomatis jadi Carbon instance
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
