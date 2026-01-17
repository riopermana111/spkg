    <?php

    use App\Http\Controllers\ProfileController;
    use Illuminate\Support\Facades\Route;
    use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
    use App\Http\Controllers\Admin\SiswaController as AdminSiswaController;
    use App\Http\Controllers\Admin\GuruController as AdminGuruController;
    use App\Http\Controllers\Kepsek\DashboardController as KepsekDashboardController;
    use App\Http\Controllers\Siswa\DashboardController as SiswaDashboardController;
    use App\Http\Controllers\Siswa\SiswaPenilaianController;
    use App\Http\Controllers\Guru\DashboardController as GuruDashboardController;
    use App\Http\Controllers\Admin\PeriodeController;
    use App\Http\Controllers\Admin\KuesionerPertanyaanController;
    use App\Http\Controllers\Admin\LaporanKuesionerController;
    use App\Http\Controllers\Admin\AdminController;
    use App\Http\Controllers\Guru\GuruPenilaianController;
    use Illuminate\Support\Facades\Auth;

    Route::get('/', function () {
        return view('welcome');
    })->middleware('redirect.role');

    Route::middleware(['auth', 'role:admin'])
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            // Dashboard Admin
            Route::get('/dashboard', [AdminDashboardController::class, 'index'])
                ->name('dashboard');

            // Manajemen Admin
            Route::get('/manajemen-admin', [AdminController::class, 'index'])->name('index');
            Route::post('/manajemen-admin', [AdminController::class, 'store'])->name('store');
            Route::put('/manajemen-admin/{admin}', [AdminController::class, 'update'])->name('update');
            Route::delete('/manajemen-admin/{admin}', [AdminController::class, 'destroy'])
                ->name('destroy');
            
            Route::get('/siswa/search', [AdminSiswaController::class, 'search'])
                ->name('siswa.search');

            Route::get('/guru/search', [AdminGuruController::class, 'search'])
                ->name('guru.search');

            Route::get('/periode/search', [PeriodeController::class, 'search'])
                ->name('periode.search');
            
            Route::get('/kuesioner/search', [PeriodeController::class, 'search'])
                ->name('kuesioner.search');

            Route::get('periode/{periode}/kuesioner', [PeriodeController::class, 'kuesioner'])
            ->name('periode.kuesioner');
            
            Route::post('periode/{periode}/kuesioner-bulk', [KuesionerPertanyaanController::class, 'storeBulk'])
            ->name('periode.kuesioner.bulk-store');

            Route::get('/periode/{id}/kuesioner', [KuesionerPertanyaanController::class, 'loadByPeriode'])
            ->name('periode.kuesioner.load');

            Route::delete('/kuesioner/{pertanyaan}', [KuesionerPertanyaanController::class, 'destroy'])
            ->name('kuesioner.destroy');

            Route::get('periode/{periode}/responden-total', [PeriodeController::class, 'respondenTotal'])
            ->name('periode.responden-total');

            Route::get('periode/{periodeId}/responden-total', [KuesionerPertanyaanController::class, 'totalResponden'])
            ->name('periode.responden-total');

            // ========= ROUTE LAPORAN KUESIONER =========
            Route::prefix('laporan')
                ->name('laporan.')
                ->group(function () {
                    // Halaman utama laporan (rekap per guru)
                    Route::get('kuesioner', [LaporanKuesionerController::class, 'index'])
                        ->name('kuesioner.index');

                    // Export rekap CSV (yang kamu klik di tombol "Export CSV")
                    Route::get('kuesioner/export', [LaporanKuesionerController::class, 'exportRekap'])
                        ->name('kuesioner.export');

                    // (opsional) kalau mau akses by /laporan/kuesioner/{periode}
                    Route::get('kuesioner/{periode}', [LaporanKuesionerController::class, 'byPeriode'])
                        ->name('kuesioner.by-periode');

                    // Detail per guru
                    Route::get('kuesioner/{periode}/guru/{guru}', [LaporanKuesionerController::class, 'detailGuru'])
                        ->name('kuesioner.detail-guru');

                    // Export detail per guru
                    Route::get('kuesioner/{periode}/guru/{guru}/export', [LaporanKuesionerController::class, 'exportDetailGuru'])
                        ->name('kuesioner.detail-export');
                });

            // Manajemen Siswa
            Route::resource('siswa', AdminSiswaController::class)->except(['show']);

            // Manajemen Guru
            Route::resource('guru', AdminGuruController::class)->except(['show']);
            
            // Manajemen Periode
            Route::resource('periode', PeriodeController::class)->except(['show']);

            // Kuesioner/pertanyaan (nanti)
            // Route::resource('kuesioner', KuesionerController::class);

        });

    // Route::middleware(['auth', 'role:kepsek'])
    //     ->prefix('kepsek')
    //     ->name('kepsek.')
    //     ->group(function () {

    //         // Dashboard Admin
    //         Route::get('/dashboard', [KepsekDashboardController::class, 'index'])
    //             ->name('dashboard');
    //     });

    Route::middleware(['auth', 'role:guru'])
        ->prefix('guru')
        ->name('guru.')
        ->group(function () {

            // Dashboard Guru
            Route::get('/dashboard', [GuruDashboardController::class, 'index'])
                ->name('dashboard');
            Route::get('/penilaian-saya', [GuruPenilaianController::class, 'index'])->name('penilaian');
        });

    Route::middleware(['auth', 'role:siswa'])
        ->prefix('siswa')
        ->name('siswa.')
        ->group(function () {

            // Dashboard Siswa
            Route::get('/dashboard', [SiswaDashboardController::class, 'index'])
                ->name('dashboard');
            
            // PENILAIAN
            Route::get('/penilaian', [SiswaPenilaianController::class, 'index'])
                ->name('penilaian.index');

            // MENGIRIM PENILAIAN
            Route::post('/penilaian', [SiswaPenilaianController::class, 'store'])
            ->name('penilaian.store');

            // RIWAYAT PENILAIAN
            Route::get('/riwayat-penilaian', [SiswaPenilaianController::class, 'riwayat'])
                ->name('penilaian.riwayat');
        });

    Route::middleware(['auth'])
        ->prefix('{role}')
        ->group(function () {

            Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
            Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
            Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

        });

    Route::middleware(['auth'])->get('/profile', function () {
        $user = Auth::user();   // 
        return redirect()->route('profile.edit', ['role' => $user->role]);
    });

    Route::middleware(['auth'])->get('/dashboard', function () {
        $user = Auth::user();

        return match ($user->role) {
            'siswa' => redirect()->route('siswa.dashboard'),
            'guru'  => redirect()->route('guru.dashboard'),
            'admin' => redirect()->route('admin.dashboard'),
            default => abort(403, 'Role tidak dikenali.'),
        };
    })->name('dashboard.redirect');

    Route::middleware(['auth'])
        ->get('/{role}', function ($role) {
            $user = Auth::user();

            // Kalau role di URL bukan salah satu yang valid, langsung paksa ke role user
            if (! in_array($role, ['siswa', 'guru', 'admin'])) {
                return redirect()->route($user->role . '.dashboard');
            }

            // Kalau role di URL beda dengan role user, paksa ke rolenya sendiri
            if ($role !== $user->role) {
                return redirect()->route($user->role . '.dashboard');
            }

            // Kalau sesuai → /siswa -> /siswa/dashboard, dst.
            return redirect()->route($role . '.dashboard');

        })->whereIn('role', ['siswa', 'guru', 'admin']);

    Route::middleware(['auth'])
        ->get('/{anything}/dashboard', function ($anything) {
            $user = Auth::user();

            // Kalau segmen pertama BUKAN siswa/guru/admin → anggap typo, paksa ke dashboard role user
            if (! in_array($anything, ['siswa', 'guru', 'admin'])) {
                return redirect()->route($user->role . '.dashboard');
            }

            // Kalau ternyata valid tapi beda role, role middleware di grup yang akan handle.
            // (tapi untuk jaga-jaga bisa juga dipaksa di sini)
            if ($anything !== $user->role) {
                return redirect()->route($user->role . '.dashboard');
            }

            // Kalau segmen valid & sesuai, biarkan route group yang menangani
            // (ini sebenarnya jarang kepakai karena /siswa/guru/admin/dashboard
            // sudah tertangani oleh route yang lebih spesifik)
            return redirect()->route($anything . '.dashboard');
        })
        ->where('anything', '.*');

    require __DIR__.'/auth.php';
