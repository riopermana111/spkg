<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KuesionerPertanyaan extends Model
{
    use HasFactory;

    protected $table = 'kuesioner_pertanyaan';

    protected $fillable = [
        'periode_id',
        'kode',
        'teks_pertanyaan',
        'urutan',
    ];

    public function periode()
    {
        return $this->belongsTo(Periode::class);
    }

    public function jawaban()
    {
        return $this->hasMany(KuesionerJawaban::class, 'pertanyaan_id');
    }
}
