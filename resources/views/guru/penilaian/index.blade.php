{{-- resources/views/guru/penilaian/index.blade.php --}}
<x-app-layout title="Penilaian Saya">
    <div class="py-20 lg:py-10">
        <div class="card-container mx-auto px-3 lg:px-8 space-y-6">

            {{-- HEADER --}}
            <div class="pb-4 border-b border-gray-200 dark:border-gray-800 flex flex-col gap-1.5">
                <div class="flex items-center gap-2">
                    <div>
                        <h1 class="text-lg lg:text-xl font-semibold text-gray-900 dark:text-gray-100">
                            Penilaian dari Siswa
                        </h1>
                        <p class="mt-0.5 text-[11px] lg:text-xs text-gray-500 dark:text-gray-400">
                            Umpan balik tertulis dari siswa terhadap kinerja Anda sebagai guru.
                            Identitas siswa disamarkan untuk menjaga kerahasiaan.
                        </p>
                    </div>
                </div>
            </div>

            @php
                $selectedPeriode = null;
                if (!empty($periodeDipilih) && isset($periodes)) {
                    $selectedPeriode = $periodes->firstWhere('id', $periodeDipilih);
                }

                // kelompokkan jawaban berdasarkan pertanyaan_id
                // dan urutkan pertanyaan berdasarkan urutan (dari tabel kuesioner_pertanyaan)
                $groupedByQuestion = $jawaban
                    ->filter(fn($j) => $j->pertanyaan) // pastikan relasi ada
                    ->groupBy('pertanyaan_id')
                    ->sortBy(function ($group) {
                        return optional($group->first()->pertanyaan)->urutan ?? 9999;
                    });
            @endphp

            {{-- FILTER PERIODE --}}
            <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 
                        p-4 lg:p-5 shadow-sm">
                <form method="GET"
                    class="w-full flex flex-col gap-4 sm:gap-3 sm:flex-row sm:items-center sm:justify-between">

                    {{-- KIRI: Select Periode + Tombol --}}
                    <div class="w-full sm:max-w-md">
                        <label class="block text-[11px] font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                            Periode Kuesioner
                        </label>

                        <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                            <select
                                name="periode"
                                class="w-full sm:flex-1 rounded-xl border border-gray-300 dark:border-gray-700 
                                    bg-white dark:bg-gray-900 text-xs px-3 py-2.5
                                    text-gray-800 dark:text-gray-100
                                    focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500 transition"
                            >
                                @forelse($periodes as $periode)
                                    <option value="{{ $periode->id }}"
                                        @selected($periodeDipilih == $periode->id)>
                                        {{ $periode->nama ?? ('Periode #' . $periode->id) }}
                                    </option>
                                @empty
                                    <option value="">Belum ada periode kuesioner</option>
                                @endforelse
                            </select>

                            <button
                                type="submit"
                                class="inline-flex justify-center items-center gap-1.5 rounded-xl 
                                    bg-indigo-600 px-4 py-2.5 text-xs font-semibold text-white shadow-sm
                                    hover:bg-indigo-700
                                    focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-1
                                    sm:w-auto w-full"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"
                                        d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
                                </svg>
                                <span>Tampilkan</span>
                            </button>
                        </div>
                    </div>

                    @php
                        $activePeriode = isset($periodes)
                            ? $periodes->firstWhere('is_aktif', true)
                            : null;

                        $activePeriodeLabel = $activePeriode->nama
                            ?? ($selectedPeriode->nama ?? ($periodes->first()->nama ?? '-'));
                    @endphp

                    {{-- KANAN: Info Periode Aktif + Total Respon --}}
                    <div class="w-full sm:w-auto sm:text-right text-left text-[11px] 
                                text-gray-500 dark:text-gray-400 space-y-0.5 border-t sm:border-t-0 
                                border-gray-100 dark:border-gray-800 pt-3 sm:pt-0 sm:mt-0 mt-2">
                        <p>
                            Periode aktif:
                            <span class="font-semibold text-gray-800 dark:text-gray-100">
                                {{ $activePeriodeLabel }}
                            </span>
                        </p>
                        <p>
                            Total respon:
                            <span class="font-semibold text-gray-800 dark:text-gray-100">
                                {{ $jawaban->count() }}
                            </span>
                            jawaban
                        </p>
                    </div>
                </form>
            </div>

            {{-- DAFTAR PENILAIAN / FEEDBACK PER PERTANYAAN --}}
            <div class="space-y-4">
                @forelse ($groupedByQuestion as $pertanyaanId => $listJawaban)
                    @php
                        /** @var \App\Models\KuesionerPertanyaan|null $pertanyaan */
                        $pertanyaan = $listJawaban->first()->pertanyaan ?? null;

                        // sortir jawaban di dalam satu pertanyaan berdasarkan waktu (terbaru dulu)
                        $sortedAnswers = $listJawaban->sortByDesc('created_at');
                    @endphp

                    <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-4 lg:p-5 shadow-sm hover:shadow-md transition">
                        {{-- HEADER PERTANYAAN --}}
                        <div class="flex flex-wrap items-start justify-between gap-3 mb-3">
                            <div class="space-y-1">
                                <div class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5
                                            bg-indigo-50 text-indigo-600 text-[10px] font-semibold
                                            dark:bg-indigo-900/40 dark:text-indigo-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 dark:bg-indigo-300"></span>
                                    Pertanyaan dan Ulasan
                                    @if($pertanyaan?->kode)
                                        <span>• {{ $pertanyaan->kode }}</span>
                                    @endif
                                </div>
                                <p class="text-xs lg:text-sm font-semibold text-gray-900 dark:text-gray-100">
                                    {{ $pertanyaan?->teks_pertanyaan ?? 'Pertanyaan tidak ditemukan' }}
                                </p>
                            </div>

                            @if($pertanyaan)
                                <p class="text-[11px] text-gray-400 dark:text-gray-500">
                                    Urutan: {{ $pertanyaan->urutan }}
                                </p>
                            @endif
                        </div>

                        {{-- LIST JAWABAN SISWA UNTUK PERTANYAAN INI --}}
                        @if($sortedAnswers->isNotEmpty())
                            <div class="space-y-2 max-h-[380px] overflow-y-auto pr-1">
                                @foreach($sortedAnswers as $index => $ans)
                                    @php
                                        // alias anonim
                                        $alias = 'Siswa #' . ($index + 1);

                                        // kelas dari relasi siswa (real data dari DB)
                                        $kelas = $ans->siswa->kelas ?? null;
                                    @endphp

                                    <div class="rounded-xl bg-gray-50/80 dark:bg-gray-800/70 px-3 py-2.5 border border-gray-100 dark:border-gray-800">
                                        <div class="flex items-center justify-between gap-2 mb-1">
                                            <div class="space-y-0.5">
                                                <p class="text-[11px] font-semibold text-gray-800 dark:text-gray-100">
                                                    {{ $alias }}
                                                    {{-- @if($kelas)
                                                        <span class="text-[10px] text-gray-500 dark:text-gray-400">
                                                            • {{ $kelas }}
                                                        </span>
                                                    @endif --}}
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
                        @else
                            <p class="text-[11px] text-gray-500 dark:text-gray-400">
                                Belum ada jawaban untuk pertanyaan ini.
                            </p>
                        @endif
                    </div>
                @empty
                    <div class="bg-white dark:bg-gray-900 rounded-2xl border border-dashed border-gray-300 dark:border-gray-700 p-6 text-center">
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Belum ada penilaian dari siswa untuk periode ini.
                        </p>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>
