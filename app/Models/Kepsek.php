<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kepsek extends Model
{
    use HasFactory;

    // nama tabel bukan "kepseks"
    protected $table = 'kepsek';

    protected $fillable = [
        'user_id',
        'nama_lengkap',
        'nip',
        'periode_jabatan',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
