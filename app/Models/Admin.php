<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    use HasFactory;

    // tabel: admins (ini defaultnya udah bener)
    protected $table = 'admin';

    protected $fillable = [
        'user_id',
        'nama_lengkap',
        'jabatan',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
