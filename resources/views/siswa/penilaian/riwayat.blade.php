<x-app-layout title="Riwayat Penilaian">
    <div class="py-20 lg:py-10">
        <div class="card-container mx-auto px-3 lg:px-8 space-y-6">

            @php
                $siswaName = $siswa->nama_lengkap ?? $user->name ?? 'Siswa';
                $kelas     = $siswa->kelas ?? null;
            @endphp

            {{-- HEADER --}}
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div class="space-y-1">
                    <p class="text-[11px] font-semibold tracking-wide uppercase text-indigo-500 dark:text-indigo-300">
                        Riwayat Penilaian
                    </p>
                    <h1 class="text-xl lg:text-2xl font-bold text-gray-900 dark:text-gray-100">
                        Penilaian yang pernah kamu kirim
                    </h1>
                    <p class="text-xs lg:text-sm text-gray-500 dark:text-gray-400">
                        Di sini kamu bisa melihat kembali penilaian yang sudah kamu berikan
                        kepada guru pada periode-periode sebelumnya.
                    </p>
                </div>

                {{-- <div class="inline-flex items-center gap-2 rounded-full border border-gray-200 dark:border-gray-700 px-3 py-1.5 bg-white dark:bg-gray-900">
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
                </div> --}}
            </div>

            {{-- RIWAYAT PER PERIODE --}}
            <div class="space-y-4">
                @forelse($groupedJawab as $periodeId => $jawabPerPeriode)
                    @php
                        $periode = $jawabPerPeriode->first()->periode ?? null;
                        $periodeNama = $periode->nama ?? 'Periode #' . $periodeId;
                    @endphp

                    <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 p-4 lg:p-5 shadow-sm hover:shadow-md transition">
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <div>
                                <p class="text-[11px] uppercase tracking-wide text-indigo-500 dark:text-indigo-300 font-semibold">
                                    Periode
                                </p>
                                <p class="text-sm font-semibold text-gray-900 dark:text-gray-100">
                                    {{ $periodeNama }}
                                </p>
                                @if($periode && ($periode->tanggal_mulai || $periode->tanggal_selesai))
                                    <p class="text-[11px] text-gray-500 dark:text-gray-400">
                                        {{ optional($periode->tanggal_mulai)->format('d M Y') ?? '?' }}
                                        –
                                        {{ optional($periode->tanggal_selesai)->format('d M Y') ?? '?' }}
                                    </p>
                                @endif
                            </div>

                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-200">
                                {{ $jawabPerPeriode->pluck('guru_id')->filter()->unique()->count() }} guru dinilai
                            </span>
                        </div>

                        <div class="space-y-2 max-h-[360px] overflow-y-auto pr-1">
                            @foreach($jawabPerPeriode as $ans)
                                @php
                                    $guruNama = $ans->guru->nama_lengkap ?? 'Guru';
                                @endphp

                                <div class="rounded-xl border border-gray-100 dark:border-gray-800 bg-gray-50/80 dark:bg-gray-800/70 px-3 py-2.5">
                                    <div class="flex items-center justify-between gap-2 mb-1">
                                        <div class="space-y-0.5">
                                            <p class="text-[11px] font-semibold text-gray-800 dark:text-gray-100">
                                                {{ $guruNama }}
                                            </p>
                                            @if($ans->created_at)
                                                <p class="text-[10px] text-gray-500 dark:text-gray-400">
                                                    {{ $ans->created_at->format('d M Y, H:i') }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>

                                    <p class="mt-1 text-[11px] lg:text-xs leading-relaxed text-gray-700 dark:text-gray-200">
                                        {{ $ans->jawaban_teks }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-gray-300 dark:border-gray-700 p-6 text-center bg-white dark:bg-gray-900">
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Belum ada riwayat penilaian yang bisa ditampilkan.
                        </p>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>
