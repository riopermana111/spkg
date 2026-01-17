<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KuesionerJawaban extends Model
{
    protected $table = 'kuesioner_jawaban';

    protected $fillable = [
        'periode_id',
        'pertanyaan_id',
        'siswa_id',
        'guru_id',
        'jawaban_teks',
    ];

    public function periode()
    {
        return $this->belongsTo(Periode::class);
    }

    public function pertanyaan()
    {
        return $this->belongsTo(KuesionerPertanyaan::class, 'pertanyaan_id');
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }
}
