<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold tracking-wide text-indigo-500 uppercase">
                    Sistem Penilaian Kinerja Guru
                </p>
                <h2 class="mt-1 font-semibold text-xl text-gray-800 dark:text-gray-100 leading-tight">
                    Hai, {{ auth()->user()->name }} 👋
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Anda login sebagai
                    <span class="font-semibold capitalize">
                        {{ auth()->user()->role }}
                    </span>
                </p>
            </div>

            <div class="hidden sm:flex items-center gap-3 text-xs sm:text-sm">
                <span class="px-3 py-1 rounded-full bg-indigo-100 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300">
                    Tahun Ajaran 2024/2025
                </span>
                <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300">
                    Mode Akademik
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            {{-- Banner akademik --}}
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-indigo-500 via-sky-500 to-emerald-400 shadow-lg">
                <div class="absolute inset-0 opacity-15 dark:opacity-20"
                     style="background-image: radial-gradient(circle at 10% 20%, #fff 0, transparent 50%), radial-gradient(circle at 80% 0, #fff 0, transparent 50%);">
                </div>

                <div class="relative px-6 py-6 sm:px-8 sm:py-7 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h3 class="text-lg sm:text-xl font-semibold text-white">
                            Dashboard Akademik
                        </h3>
                        <p class="mt-1 text-sm sm:text-base text-indigo-50 max-w-xl">
                            Pantau dan kelola proses penilaian kinerja guru secara terstruktur dan transparan.
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <div class="bg-white/10 border border-white/20 rounded-xl px-4 py-2 text-xs sm:text-sm text-white backdrop-blur">
                            <span class="block font-semibold">Status Sistem</span>
                            <span class="block text-indigo-50/90">Aktif & Siap Digunakan</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- KONTEN BERDASARKAN ROLE --}}
            @php
                $role = auth()->user()->role;
            @endphp

            {{-- ADMIN --}}
            @if ($role === 'admin')
                <div class="space-y-6">
                    {{-- Statistik ringkas --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-5">
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Total Siswa</p>
                            <p class="mt-3 text-2xl font-semibold text-gray-900 dark:text-white">–</p>
                            <p class="mt-1 text-xs text-gray-400">Data real diambil nanti dari DB</p>
                        </div>

                        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-5">
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Total Guru</p>
                            <p class="mt-3 text-2xl font-semibold text-gray-900 dark:text-white">–</p>
                            <p class="mt-1 text-xs text-gray-400">Rekap seluruh guru aktif</p>
                        </div>

                        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-5">
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Periode Aktif</p>
                            <p class="mt-3 text-lg font-semibold text-gray-900 dark:text-white">–</p>
                            <p class="mt-1 text-xs text-gray-400">Atur periode penilaian di menu admin</p>
                        </div>

                        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-5">
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Penilaian Masuk</p>
                            <p class="mt-3 text-2xl font-semibold text-gray-900 dark:text-white">–</p>
                            <p class="mt-1 text-xs text-gray-400">Total respon kuesioner siswa</p>
                        </div>
                    </div>

                    {{-- Menu utama admin --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                        <a href="#"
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

                        <a href="#"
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

                        <a href="#"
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

                        <a href="#"
                           class="group bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-5 flex flex-col justify-between hover:border-indigo-400 hover:shadow-md transition">
                            <div>
                                <h4 class="font-semibold text-gray-900 dark:text-white">Laporan & Rekap</h4>
                                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                                    Lihat rekap penilaian per guru, per kelas, dan per mata pelajaran.
                                </p>
                            </div>
                            <span class="mt-4 text-xs font-semibold text-indigo-600 group-hover:text-indigo-700 dark:text-indigo-300">
                                Buka Laporan →
                            </span>
                        </a>
                    </div>
                </div>
            @endif

            {{-- SISWA --}}
            @if ($role === 'siswa')
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div class="md:col-span-2 bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-5">
                            <h3 class="font-semibold text-gray-900 dark:text-white">
                                Penilaian Kinerja Guru
                            </h3>
                            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                                Silakan isi penilaian secara jujur dan objektif untuk membantu meningkatkan kualitas
                                pembelajaran di sekolah.
                            </p>
                            <div class="mt-4">
                                <a href="#"
                                   class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-semibold
                                          bg-indigo-600 text-white hover:bg-indigo-700 transition">
                                    Mulai Penilaian
                                </a>
                            </div>
                        </div>

                        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-5">
                            <h4 class="font-semibold text-gray-900 dark:text-white text-sm">
                                Informasi Akun
                            </h4>
                            <dl class="mt-3 space-y-1.5 text-xs text-gray-600 dark:text-gray-300">
                                <div class="flex justify-between">
                                    <dt>NIS</dt>
                                    <dd class="font-mono text-[11px]">
                                        {{-- nanti isi dari relasi siswa --}}
                                        {{ optional(auth()->user()->siswa)->nis ?? '-' }}
                                    </dd>
                                </div>
                                <div class="flex justify-between">
                                    <dt>Kelas</dt>
                                    <dd>{{ optional(auth()->user()->siswa)->kelas ?? '-' }}</dd>
                                </div>
                            </dl>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-5">
                        <h3 class="font-semibold text-gray-900 dark:text-white text-sm">
                            Riwayat Penilaian
                        </h3>
                        <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                            Tabel riwayat penilaian akan ditampilkan di sini (per guru / mata pelajaran) setelah fitur
                            backend dibuat.
                        </p>
                    </div>
                </div>
            @endif

            {{-- GURU --}}
            @if ($role === 'guru')
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-5">
                            <h3 class="font-semibold text-gray-900 dark:text-white text-sm">
                                Ringkasan Nilai Anda
                            </h3>
                            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                Rata-rata nilai dan aspek penilaian akan muncul di sini.
                            </p>
                            <div class="mt-4 flex gap-3">
                                <div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Rata-rata Nilai</p>
                                    <p class="text-2xl font-semibold text-indigo-600 dark:text-indigo-300">–</p>
                                </div>
                            </div>
                        </div>

                        <div class="md:col-span-2 bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-5">
                            <h3 class="font-semibold text-gray-900 dark:text-white text-sm">
                                Komentar Siswa
                            </h3>
                            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                Daftar komentar anonimus dari siswa akan ditampilkan di sini untuk bahan refleksi dan pengembangan diri.
                            </p>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-5">
                        <div class="flex items-center justify-between">
                            <h3 class="font-semibold text-gray-900 dark:text-white text-sm">
                                Detail Penilaian Per Kelas / Mapel
                            </h3>
                            <a href="#"
                               class="text-xs font-semibold text-indigo-600 hover:text-indigo-700 dark:text-indigo-300">
                                Lihat Detail →
                            </a>
                        </div>
                        <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                            Grafik dan tabel detail penilaian per kelas dan mata pelajaran akan kamu tampilkan di sini nanti.
                        </p>
                    </div>
                </div>
            @endif

            {{-- KEPSEK --}}
            @if ($role === 'kepsek')
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-5">
                            <h3 class="font-semibold text-gray-900 dark:text-white text-sm">
                                Ringkasan Sekolah
                            </h3>
                            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                Gambaran umum data penilaian kinerja guru.
                            </p>
                            <div class="mt-4 grid grid-cols-2 gap-3 text-xs">
                                <div>
                                    <p class="text-gray-500 dark:text-gray-400">Total Guru</p>
                                    <p class="text-lg font-semibold text-gray-900 dark:text-white">–</p>
                                </div>
                                <div>
                                    <p class="text-gray-500 dark:text-gray-400">Total Siswa</p>
                                    <p class="text-lg font-semibold text-gray-900 dark:text-white">–</p>
                                </div>
                                <div>
                                    <p class="text-gray-500 dark:text-gray-400">Periode Aktif</p>
                                    <p class="text-sm font-semibold text-gray-900 dark:text-white">–</p>
                                </div>
                                <div>
                                    <p class="text-gray-500 dark:text-gray-400">Respon Masuk</p>
                                    <p class="text-lg font-semibold text-gray-900 dark:text-white">–</p>
                                </div>
                            </div>
                        </div>

                        <div class="md:col-span-2 bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-5">
                            <div class="flex items-center justify-between">
                                <h3 class="font-semibold text-gray-900 dark:text-white text-sm">
                                    Laporan Penilaian Guru
                                </h3>
                                <a href="#"
                                   class="text-xs font-semibold text-indigo-600 hover:text-indigo-700 dark:text-indigo-300">
                                    Buka Laporan Lengkap →
                                </a>
                            </div>
                            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                Nanti di sini bisa ditampilkan tabel/grafik nilai rata-rata per guru dan per mata pelajaran,
                                serta tombol unduh laporan (PDF/Excel).
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            {{-- fallback kalau role belum dikenali --}}
            @if (! in_array($role, ['admin', 'siswa', 'guru', 'kepsek']))
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/60 p-6">
                    <p class="text-sm text-gray-600 dark:text-gray-300">
                        Role Anda belum memiliki tampilan dashboard khusus. Silakan hubungi admin sistem.
                    </p>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
