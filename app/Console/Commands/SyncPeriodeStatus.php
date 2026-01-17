<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Periode;

class SyncPeriodeStatus extends Command
{
    protected $signature = 'periode:sync-status';
    protected $description = 'Sinkron status aktif periode berdasarkan tanggal';

    public function handle()
    {
        Periode::syncIsAktifByTanggal();
        $this->info('Status periode berhasil disinkron.');
    }
}
