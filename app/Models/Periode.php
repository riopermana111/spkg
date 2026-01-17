<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Carbon;

class Periode extends Model
{
    use HasFactory;

    protected $table = 'periode';

    protected $fillable = [
        'nama',
        'tahun_ajaran',
        'semester',
        'tanggal_mulai',
        'tanggal_selesai',
        'is_aktif',
    ];

    protected $casts = [
        'tanggal_mulai'   => 'date',
        'tanggal_selesai' => 'date',
        'is_aktif'        => 'boolean',
    ];

    public function pertanyaan()
    {
        return $this->hasMany(\App\Models\KuesionerPertanyaan::class);
    }

    public function jawaban()
    {
        return $this->hasMany(KuesionerJawaban::class);
    }

    public static function syncIsAktifByTanggal(): void
    {
        $today = now()->toDateString();

        // Set aktif untuk periode yang tanggalnya sedang berjalan
        static::whereDate('tanggal_mulai', '<=', $today)
            ->whereDate('tanggal_selesai', '>=', $today)
            ->update(['is_aktif' => true]);

        // Set non-aktif untuk periode yang di luar range hari ini
        static::where(function ($q) use ($today) {
            $q->whereDate('tanggal_selesai', '<', $today)
              ->orWhereDate('tanggal_mulai', '>', $today);
        })->update(['is_aktif' => false]);
    }

    public function getIsAktifAutoAttribute(): bool
    {
        $today = now()->startOfDay();

        return $this->tanggal_mulai && $this->tanggal_selesai
            && $today->between($this->tanggal_mulai, $this->tanggal_selesai);
    }
}
