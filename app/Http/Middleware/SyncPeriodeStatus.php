<?php

namespace App\Http\Middleware;

use App\Models\Periode;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\Response;

class SyncPeriodeStatus
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! cache()->has('periode_sync_today')) {

            $today = Carbon::today();
            $activePeriodeId = null;

            // Sinkron status tanggal
            Periode::chunk(50, function ($periodes) use ($today, &$activePeriodeId) {
                foreach ($periodes as $p) {

                    if (! $p->tanggal_mulai || ! $p->tanggal_selesai) {
                        continue;
                    }

                    // Apakah periode sedang berjalan?
                    $active = $today->between($p->tanggal_mulai, $p->tanggal_selesai);

                    if ($active) {
                        // Simpan periode yang seharusnya menjadi aktif
                        $activePeriodeId = $p->id;
                    }

                    // Update jika status berubah
                    if ($p->is_aktif !== $active) {
                        $p->is_aktif = $active;
                        $p->save();
                    }
                }
            });

            // Pastikan hanya 1 periode yang aktif
            if ($activePeriodeId) {
                Periode::where('id', '!=', $activePeriodeId)
                    ->where('is_aktif', true)
                    ->update(['is_aktif' => false]);
            }

            cache()->put('periode_sync_today', true, now()->endOfDay());
        }

        return $next($request);
    }
}
