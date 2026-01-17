{{-- resources/views/siswa/dashboard.blade.php --}}
<x-app-layout title="Beranda">
    <div class="py-20 lg:py-10">
        <div class="card-container mx-auto px-3 lg:px-8 space-y-6">

            @php
                $siswaName = $siswa->nama_lengkap ?? $user->name ?? 'Siswa';
                $kelas     = $siswa->kelas ?? null;

                $activePeriodeLabel = $activePeriode->nama
                    ?? ($periodes->first()->nama ?? 'Belum ada periode');

                $sudahIsiAktif = $totalJawabanAktif > 0;
            @endphp

            {{-- HEADER --}}
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div class="space-y-1">
                    <p class="text-[11px] font-semibold tracking-wide uppercase text-indigo-500 dark:text-indigo-300">
                        Beranda Siswa
                    </p>
                    <h1 class="text-xl lg:text-2xl font-bold text-gray-900 dark:text-gray-100">
                        Halo, {{ $siswaName }}
                    </h1>
                    <p class="text-xs lg:text-sm text-gray-500 dark:text-gray-400">
                        Di halaman ini kamu bisa melihat status pengisian penilaian guru
                        dan beberapa informasi terkait kuesioner.
                    </p>
                </div>

                {{-- <div class="flex flex-col items-start lg:items-end gap-2">
                    <div class="inline-flex items-center gap-2 rounded-full border border-gray-200 dark:border-gray-700 px-3 py-1.5 bg-white dark:bg-gray-900">
                        <span class="w-6 h-6 rounded-full bg-indigo-100 dark:bg-indigo-900/60 flex items-center justify-center text-[10px] font-semibold text-indigo-700 dark:text-indigo-200">
                            {{ strtoupper(Str::substr($siswaName, 0, 1)) }}
                        </span>
                        <div class="text-[11px] leading-tight">
                            <p class="font-semibold text-gray-800 dark:text-gray-100">
                                {{ $siswaName }}
                            </p>
                            <p class="text-gray-500 dark:text-gray-400">
                                Siswa
                                @if($kelas)
                                    • Kelas {{ $kelas }}
                                @endif
                            </p>
                        </div>
                    </div>
                </div> --}}
            </div>

            {{-- RINGKASAN STATUS --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 lg:gap-4">
                {{-- Status periode aktif --}}
                <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 p-4 shadow-sm hover:shadow-md transition">
                    <p class="text-[11px] text-gray-500 dark:text-gray-400 mb-1">
                        Kuesioner periode aktif {{ $activePeriodeLabel }}
                    </p>

                    <div class="flex items-center gap-2 mb-1.5">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold
                            {{ $sudahIsiAktif
                                ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300'
                                : 'bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300' }}">
                            {{ $sudahIsiAktif ? 'Sudah mengisi' : 'Belum mengisi' }}
                        </span>
                    </div>

                    <p class="text-[11px] text-gray-600 dark:text-gray-300">
                        Kamu telah mengisi
                        <span class="font-semibold">{{ $totalGuruDinilaiAktif }}</span>
                        guru di periode ini.
                    </p>

                    <div class="mt-3">
                        <a
                            href="{{ route('siswa.penilaian.index') /* buat route ini nanti */ }}"
                            class="inline-flex items-center gap-1.5 rounded-xl bg-indigo-600 px-3 py-2
                                   text-[11px] font-semibold text-white shadow-sm hover:bg-indigo-700
                                   focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-1"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                      d="M12 4v16m8-8H4" />
                            </svg>
                            Isi / lanjutkan penilaian
                        </a>
                    </div>
                </div>

                {{-- Periode yang pernah diisi --}}
                <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 p-4 shadow-sm hover:shadow-md transition">
                    <p class="text-[11px] text-gray-500 dark:text-gray-400 mb-1">
                        Periode yang pernah kamu isi
                    </p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-gray-50">
                        {{ $totalPeriodePernahIsi }}
                    </p>
                    <p class="mt-1 text-[11px] text-gray-400 dark:text-gray-500">
                        Jumlah periode penilaian yang sudah kamu ikuti.
                    </p>
                </div>

                {{-- Total jawaban kamu di periode aktif --}}
                <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 p-4 shadow-sm hover:shadow-md transition">
                    <p class="text-[11px] text-gray-500 dark:text-gray-400 mb-1">
                        Jawaban di periode aktif
                    </p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-gray-50">
                        {{ $totalJawabanAktif }}
                    </p>
                    <p class="mt-1 text-[11px] text-gray-400 dark:text-gray-500">
                        Total jawaban yang sudah kamu kirim pada periode ini.
                    </p>
                </div>
            </div>

            {{-- BAGIAN BAWAH: RIWAYAT SINGKAT --}}
            <div class="grid gap-4 lg:grid-cols-3">
                {{-- Jawaban terbaru --}}
                <div class="lg:col-span-2 rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 p-4 lg:p-5 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <div>
                            <h2 class="text-sm font-semibold text-gray-900 dark:text-gray-100">
                                Riwayat Penilaian Terbaru
                            </h2>
                            <p class="text-[11px] text-gray-500 dark:text-gray-400 mt-0.5">
                                Beberapa penilaian terakhir yang sudah kamu kirimkan.
                            </p>
                        </div>
                        <a href="{{ route('siswa.penilaian.riwayat') ?? '#' }}"
                           class="text-[11px] font-semibold text-indigo-600 hover:text-indigo-700 dark:text-indigo-300 dark:hover:text-indigo-200">
                            Lihat riwayat
                        </a>
                    </div>

                    @if($recentAnswers->isNotEmpty())
                        <div class="space-y-3">
                            @foreach($recentAnswers as $ans)
                                @php
                                    $guruNama   = $ans->guru->nama_lengkap ?? 'Guru';
                                    $periodeNama = $ans->periode->nama ?? '-';
                                @endphp

                                <div class="rounded-xl border border-gray-100 dark:border-gray-800 bg-gray-50/80 dark:bg-gray-800/70 px-3 py-2.5">
                                    <div class="flex items-center justify-between gap-2 mb-1">
                                        <div class="space-y-0.5">
                                            <p class="text-[11px] font-semibold text-gray-800 dark:text-gray-100">
                                                {{ $guruNama }}
                                            </p>
                                            @if($ans->created_at)
                                                <p class="text-[10px] text-gray-500 dark:text-gray-400">
                                                    {{ $ans->created_at->format('d M Y, H:i') }} • {{ $periodeNama }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>

                                    <p class="mt-1 text-[11px] lg:text-xs leading-relaxed text-gray-700 dark:text-gray-200 line-clamp-3">
                                        {{ $ans->jawaban_teks }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="rounded-xl border border-dashed border-gray-300 dark:border-gray-700 px-4 py-6 text-center">
                            <p class="text-[11px] text-gray-500 dark:text-gray-400">
                                Belum ada riwayat penilaian. Silakan mulai mengisi penilaian pada periode aktif.
                            </p>
                        </div>
                    @endif
                </div>

                {{-- Info & panduan singkat --}}
                <div class="space-y-3">
                    <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 p-4 shadow-sm">
                        <h2 class="text-sm font-semibold text-gray-900 dark:text-gray-100 mb-1">
                            Kenapa penilaian ini penting?
                        </h2>
                        <ul class="mt-1 space-y-1.5 text-[11px] text-gray-600 dark:text-gray-300 list-disc list-inside">
                            <li>Membantu sekolah mengevaluasi kinerja guru.</li>
                            <li>Memberi kesempatan kamu menyampaikan pendapat secara sopan dan jujur.</li>
                            <li>Identitasmu dijaga dan tidak ditampilkan ke guru.</li>
                        </ul>
                    </div>

                    <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 p-4 shadow-sm">
                        <h2 class="text-sm font-semibold text-gray-900 dark:text-gray-100 mb-1">
                            Tips mengisi penilaian
                        </h2>
                        <ul class="mt-1 space-y-1.5 text-[11px] text-gray-600 dark:text-gray-300 list-disc list-inside">
                            <li>Tulis dengan bahasa yang sopan.</li>
                            <li>Fokus pada perilaku dan cara mengajar, bukan hal pribadi.</li>
                            <li>Berikan contoh konkret jika ada hal yang perlu diperbaiki.</li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
