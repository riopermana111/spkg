{{-- resources/views/guru/dashboard.blade.php --}}
<x-app-layout title="Beranda">
    <div class="py-20 lg:py-10">
        <div class="card-container mx-auto px-3 lg:px-8 space-y-6">

            @php
                // Data dasar
                $guruName = $guru->nama_lengkap ?? $user->name ?? 'Guru';
                $mapel    = $guru->pengampu_mata_pelajaran ?? null;

                // Periode aktif & label
                $activePeriode = isset($periodes)
                    ? $periodes->firstWhere('is_aktif', true)
                    : null;

                $activePeriodeLabel = $activePeriode->nama
                    ?? ($periodes->first()->nama ?? 'Belum ada periode');

                // Statistik dari koleksi jawaban
                $totalResponses           = $jawaban->count();
                $totalPeriodsWithAnswers  = $jawaban->pluck('periode_id')->unique()->count();
                $totalUniqueStudents      = $jawaban->pluck('siswa_id')->unique()->count();

                // Jawaban terbaru (max 3)
                $recentAnswers = $jawaban
                    ->sortByDesc('created_at')
                    ->take(3);
            @endphp

            {{-- HEADER DASHBOARD --}}
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div class="space-y-1">
                    <p class="text-[11px] font-semibold tracking-wide uppercase text-indigo-500 dark:text-indigo-300">
                        Beranda Guru
                    </p>
                    <h1 class="text-xl lg:text-2xl font-bold text-gray-900 dark:text-gray-100">
                        Selamat datang, {{ $guruName }}
                    </h1>
                    <p class="text-xs lg:text-sm text-gray-500 dark:text-gray-400">
                        Berikut ringkasan penilaian siswa terhadap kinerja Anda.
                        Gunakan umpan balik ini sebagai bahan refleksi dan pengembangan diri.
                    </p>
                </div>

                {{-- <div class="flex flex-col items-start lg:items-end gap-2">
                    <div class="inline-flex items-center gap-2 rounded-full border border-gray-200 dark:border-gray-700 px-3 py-1.5 bg-white dark:bg-gray-900">
                        <span class="w-6 h-6 rounded-full bg-indigo-100 dark:bg-indigo-900/60 flex items-center justify-center text-[10px] font-semibold text-indigo-700 dark:text-indigo-200">
                            {{ strtoupper(Str::substr($guruName, 0, 1)) }}
                        </span>
                        <div class="text-[11px] leading-tight">
                            <p class="font-semibold text-gray-800 dark:text-gray-100">
                                {{ $guruName }}
                            </p>
                            <p class="text-gray-500 dark:text-gray-400">
                                Guru
                                @if($mapel)
                                    • {{ is_array($mapel) ? implode(', ', $mapel) : $mapel }}
                                @endif
                            </p>
                        </div>
                    </div>
                </div> --}}
            </div>

            {{-- RINGKASAN STATISTIK --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 lg:gap-4">
                {{-- Total jawaban --}}
                <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 p-4 shadow-sm hover:shadow-md transition">
                    <p class="text-[11px] text-gray-500 dark:text-gray-400 mb-1">
                        Total jawaban siswa
                    </p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-gray-50">
                        {{ $totalResponses }}
                    </p>
                    <p class="mt-1 text-[11px] text-gray-400 dark:text-gray-500">
                        Akumulasi semua periode penilaian yang melibatkan Anda.
                    </p>
                </div>

                {{-- Periode yang pernah dinilai --}}
                <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 p-4 shadow-sm hover:shadow-md transition">
                    <p class="text-[11px] text-gray-500 dark:text-gray-400 mb-1">
                        Periode dengan penilaian
                    </p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-gray-50">
                        {{ $totalPeriodsWithAnswers }}
                    </p>
                    <p class="mt-1 text-[11px] text-gray-400 dark:text-gray-500">
                        Jumlah periode di mana siswa telah mengisi penilaian untuk Anda.
                    </p>
                </div>

                {{-- Jumlah siswa unik --}}
                <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 p-4 shadow-sm hover:shadow-md transition">
                    <p class="text-[11px] text-gray-500 dark:text-gray-400 mb-1">
                        Siswa yang memberikan penilaian
                    </p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-gray-50">
                        {{ $totalUniqueStudents }}
                    </p>
                    <p class="mt-1 text-[11px] text-gray-400 dark:text-gray-500">
                        Berdasarkan NIS siswa yang mengisi kuesioner.
                    </p>
                </div>
            </div>

            {{-- BAGIAN BAWAH: FEEDBACK TERBARU + INFO PERIODE --}}
            <div class="grid gap-4 lg:grid-cols-3">
                {{-- Feedback terbaru --}}
                <div class="lg:col-span-2 rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 p-4 lg:p-5 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <div>
                            <h2 class="text-sm font-semibold text-gray-900 dark:text-gray-100">
                                Umpan Balik Terbaru
                            </h2>
                            <p class="text-[11px] text-gray-500 dark:text-gray-400 mt-0.5">
                                Beberapa penilaian teks paling terbaru dari siswa.
                            </p>
                        </div>
                        <a href="{{ route('guru.penilaian') }}"
                           class="text-[11px] font-semibold text-indigo-600 hover:text-indigo-700 dark:text-indigo-300 dark:hover:text-indigo-200">
                            Lihat semua
                        </a>
                    </div>

                    @if($recentAnswers->isNotEmpty())
                        <div class="space-y-3">
                            @foreach($recentAnswers as $index => $ans)
                                @php
                                    $pertanyaan = $ans->pertanyaan->teks_pertanyaan ?? null;
                                    $periodeNama = $ans->periode->nama ?? null;
                                    $kelas = $ans->siswa->kelas ?? null;
                                    $alias = 'Siswa #' . ($index + 1);
                                @endphp

                                <div class="rounded-xl border border-gray-100 dark:border-gray-800 bg-gray-50/80 dark:bg-gray-800/70 px-3 py-2.5">
                                    <div class="flex items-center justify-between gap-2 mb-1">
                                        <div class="space-y-0.5">
                                            <p class="text-[11px] font-semibold text-gray-800 dark:text-gray-100">
                                                {{ $alias }}
                                                @if($kelas)
                                                    <span class="text-[10px] text-gray-500 dark:text-gray-400">
                                                        • {{ $kelas }}
                                                    </span>
                                                @endif
                                            </p>
                                            @if($ans->created_at)
                                                <p class="text-[10px] text-gray-500 dark:text-gray-400">
                                                    {{ $ans->created_at->format('d M Y, H:i') }}
                                                    @if($periodeNama)
                                                        • {{ $periodeNama }}
                                                    @endif
                                                </p>
                                            @endif
                                        </div>
                                    </div>

                                    @if($pertanyaan)
                                        <p class="text-[11px] font-semibold text-gray-800 dark:text-gray-100">
                                            {{ $pertanyaan }}
                                        </p>
                                    @endif

                                    <p class="mt-1 text-[11px] lg:text-xs leading-relaxed text-gray-700 dark:text-gray-200 line-clamp-3">
                                        {{ $ans->jawaban_teks }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="rounded-xl border border-dashed border-gray-300 dark:border-gray-700 px-4 py-6 text-center">
                            <p class="text-[11px] text-gray-500 dark:text-gray-400">
                                Belum ada umpan balik yang masuk. Penilaian akan muncul di sini setelah siswa mengisi kuesioner.
                            </p>
                        </div>
                    @endif
                </div>

                {{-- Info periode & tips --}}
                <div class="space-y-3">
                    <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 p-4 shadow-sm">
    <h2 class="text-sm font-semibold text-gray-900 dark:text-gray-100 mb-1">
        Informasi Periode Aktif
    </h2>
    <p class="text-[11px] text-gray-500 dark:text-gray-400 mb-2">
        Periode penilaian yang saat ini ditandai aktif oleh admin.
    </p>

    <div class="rounded-xl bg-indigo-50 dark:bg-indigo-900/30 px-3 py-2.5 text-[11px] text-indigo-800 dark:text-indigo-100 space-y-1">

        {{-- Nama periode atau keterangan ketika tidak ada periode aktif --}}
        <p class="font-semibold">
            @if($activePeriode)
                {{ $activePeriode->nama }}
            @else
                Belum ada periode aktif
            @endif
        </p>

        {{-- STATUS --}}
        <p class="text-[11px] text-indigo-900/80 dark:text-indigo-100 flex items-center gap-2">
            <span>Status:</span>
            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold
                {{ $activePeriode && $activePeriode->is_aktif
                    ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300'
                    : 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-300' }}">
                {{ $activePeriode && $activePeriode->is_aktif ? 'Aktif' : 'Non-aktif' }}
            </span>
        </p>

        {{-- Tanggal (tampil hanya jika aktif) --}}
        @if($activePeriode)
            <p class="flex items-center gap-1">
                <span>Tanggal:</span>
                <span class="font-medium">
                    {{ $activePeriode->tanggal_mulai?->format('d M Y') ?? '-' }}
                    –
                    {{ $activePeriode->tanggal_selesai?->format('d M Y') ?? '-' }}
                </span>
            </p>
        @else
            <p class="text-[10px] opacity-90">
                Saat ini belum ada periode penilaian yang aktif.
            </p>
        @endif

        <p class="text-[10px] opacity-90">
            Siswa hanya dapat mengisi penilaian pada periode yang sedang aktif.
        </p>
    </div>
</div>



                    <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 p-4 shadow-sm">
                        <h2 class="text-sm font-semibold text-gray-900 dark:text-gray-100 mb-1">
                            Tips Memanfaatkan Penilaian
                        </h2>
                        <ul class="mt-1 space-y-1.5 text-[11px] text-gray-600 dark:text-gray-300 list-disc list-inside">
                            <li>Perhatikan pola umpan balik yang sering muncul.</li>
                            <li>Gunakan komentar siswa sebagai bahan refleksi, bukan hukuman.</li>
                            <li>Diskusikan hasil penilaian dengan rekan guru atau kepala sekolah jika diperlukan.</li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
