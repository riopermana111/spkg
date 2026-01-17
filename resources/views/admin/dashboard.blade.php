<x-app-layout title="Beranda">
    <div class="py-20 md:py-10">
        <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            {{-- Banner --}}
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-indigo-500 via-sky-500 to-emerald-400 shadow-lg">
                <div class="absolute inset-0 opacity-15 dark:opacity-20"
                     style="background-image: radial-gradient(circle at 10% 20%, #fff 0, transparent 50%), radial-gradient(circle at 80% 0, #fff 0, transparent 50%);">
                </div>

                <div class="relative px-6 py-6 sm:px-8 sm:py-7 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h3 class="text-lg sm:text-xl font-semibold text-white">
                            Beranda Admin
                        </h3>
                        <p class="mt-1 text-sm sm:text-base text-indigo-50 max-w-xl">
                            Pantau dan kelola seluruh data akademik dan proses penilaian kinerja guru.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Statistik ringkas --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                {{-- Total siswa --}}
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-5">
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">
                        Total Siswa
                    </p>
                    <p class="mt-3 text-2xl font-semibold text-gray-900 dark:text-white">
                        {{ number_format($totalSiswa) }}
                    </p>
                    <p class="mt-1 text-xs text-gray-400">
                        Siswa terdaftar di sistem.
                    </p>
                </div>

                {{-- Total guru --}}
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-5">
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">
                        Total Guru
                    </p>
                    <p class="mt-3 text-2xl font-semibold text-gray-900 dark:text-white">
                        {{ number_format($totalGuru) }}
                    </p>
                    <p class="mt-1 text-xs text-gray-400">
                        Guru aktif yang terdata.
                    </p>
                </div>

                {{-- Periode aktif --}}
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-5">
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">
                        Periode Aktif
                    </p>

                    <div class="mt-3 flex items-center gap-2">
                        <p class="text-sm font-semibold text-gray-900 dark:text-white">
                            {{ $periodeAktif?->nama ?? 'Belum diset' }}
                        </p>

                        @if($periodeAktif)
                            @if($periodeAktif->is_aktif)
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full
                                             bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300
                                             text-[11px] font-medium">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd"
                                              d="M16.707 5.293a1 1 0 010 1.414l-7.25 7.25a1 1 0 01-1.414 0l-3.25-3.25a1 1 0 111.414-1.414l2.543 2.543 6.543-6.543a1 1 0 011.414 0z"
                                              clip-rule="evenodd" />
                                    </svg>
                                    Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full
                                             bg-gray-200 text-gray-600 dark:bg-gray-800 dark:text-gray-400
                                             text-[11px] font-medium">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" stroke="currentColor" fill="none">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M6 6l8 8M14 6l-8 8" />
                                    </svg>
                                    Non-aktif
                                </span>
                            @endif
                        @endif
                    </div>

                    <p class="mt-1 text-xs text-gray-400">
                        Atur di menu <span class="font-medium">Periode & Kuesioner</span>.
                    </p>
                </div>

                {{-- Penilaian masuk --}}
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-5">
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">
                        Penilaian Masuk
                    </p>
                    <p class="mt-3 text-2xl font-semibold text-gray-900 dark:text-white">
                        {{ number_format($totalJawabanKuesioner) }}
                    </p>
                    <p class="mt-1 text-xs text-gray-400">
                        Total jawaban kuesioner dari
                        <span class="font-semibold text-gray-600 dark:text-gray-200">
                            {{ $totalRespondenUnik }}
                        </span>
                        siswa.
                    </p>
                </div>
            </div>

            {{-- Menu utama admin --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                {{-- Manajemen Admin --}}
                <a href="{{ route('admin.index') }}"
                   class="group bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-5 flex flex-col justify-between hover:border-indigo-400 hover:shadow-md transition">
                    <div>
                        <h4 class="font-semibold text-gray-900 dark:text-white">Manajemen Admin</h4>
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                            Tambah, ubah, dan kelola data akun Admin.
                        </p>
                    </div>
                    <span class="mt-4 text-xs font-semibold text-indigo-600 group-hover:text-indigo-700 dark:text-indigo-300">
                        Kelola Admin →
                    </span>
                </a>

                {{-- Manajemen Siswa --}}
                <a href="{{ route('admin.siswa.index') }}"
                   class="group bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-5 flex flex-col justify-between hover:border-indigo-400 hover:shadow-md transition">
                    <div>
                        <h4 class="font-semibold text-gray-900 dark:text-white">Manajemen Siswa</h4>
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                            Tambah, ubah, dan kelola data akun siswa beserta profil akademiknya.
                        </p>
                    </div>
                    <span class="mt-4 text-xs font-semibold text-indigo-600 group-hover:text-indigo-700 dark:text-indigo-300">
                        Kelola Siswa →
                    </span>
                </a>

                {{-- Manajemen Guru --}}
                <a href="{{ route('admin.guru.index') }}"
                   class="group bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-5 flex flex-col justify-between hover:border-indigo-400 hover:shadow-md transition">
                    <div>
                        <h4 class="font-semibold text-gray-900 dark:text-white">Manajemen Guru</h4>
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                            Atur data guru, mata pelajaran, dan penugasan mengajar per kelas.
                        </p>
                    </div>
                    <span class="mt-4 text-xs font-semibold text-indigo-600 group-hover:text-indigo-700 dark:text-indigo-300">
                        Kelola Guru →
                    </span>
                </a>

                {{-- Periode & Kuesioner --}}
                <a href="{{ route('admin.periode.index') }}"
                   class="group bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-5 flex flex-col justify-between hover:border-indigo-400 hover:shadow-md transition">
                    <div>
                        <h4 class="font-semibold text-gray-900 dark:text-white">Periode & Kuesioner</h4>
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                            Atur semester aktif dan susunan pertanyaan penilaian kinerja guru.
                        </p>
                    </div>
                    <span class="mt-4 text-xs font-semibold text-indigo-600 group-hover:text-indigo-700 dark:text-indigo-300">
                        Pengaturan Penilaian →
                    </span>
                </a>

                {{-- Laporan & Rekap --}}
                <a href="{{ route('admin.laporan.kuesioner.index') }}"
                   class="group bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-5 flex flex-col justify-between hover:border-indigo-400 hover:shadow-md transition">
                    <div>
                        <h4 class="font-semibold text-gray-900 dark:text-white">Laporan & Rekap</h4>
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                            Lihat rekap penilaian per guru dan export data ke CSV.
                        </p>
                    </div>
                    <span class="mt-4 text-xs font-semibold text-indigo-600 group-hover:text-indigo-700 dark:text-indigo-300">
                        Buka Laporan →
                    </span>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
