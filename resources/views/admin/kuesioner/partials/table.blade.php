{{-- WRAPPER: DATA KUESIONER + SUMMARY RESPONDEN --}}
<div class="flex flex-col lg:flex-row gap-4 lg:gap-6 items-stretch">

    {{-- =========================
        KOLOM KIRI: TABEL KUESIONER
    ========================== --}}
    <div class="flex-1 min-w-0">

        {{-- CARD KUESIONER --}}
        <div class="rounded-2xl border border-gray-100 dark:border-gray-800 bg-white dark:bg-gray-900 shadow-sm">

            {{-- HEADER + TOMBOL MANAJEMEN --}}
            <div class="px-4 lg:px-5 py-3.5 border-b border-gray-100 dark:border-gray-800 flex flex-col md:flex-row items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[11px] font-semibold text-gray-700 dark:text-gray-200 uppercase tracking-wide">
                        Data Kuesioner
                    </p>
                    <p class="text-[11px] text-gray-400 dark:text-gray-500 truncate">
                        Daftar pertanyaan yang harus dijawab siswa pada periode ini.
                    </p>
                </div>

                <button
                    type="button"
                    @click="openManageKuesioner(@js([
                        // kalau ada periode aktif, kirim id & nama-nya
                        'id'         => optional($periodeAktif)->id,
                        'nama'       => optional($periodeAktif)->nama,
                        // daftar pertanyaan dari DB (periode aktif)
                        'pertanyaan' => ($pertanyaan instanceof \Illuminate\Pagination\LengthAwarePaginator
                            ? $pertanyaan->pluck('teks_pertanyaan')->values()
                            : collect($pertanyaan)->pluck('teks_pertanyaan')->values()),
                    ]))"
                    class="w-full md:w-auto inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-xl
                        text-[11px] lg:text-xs font-semibold
                        text-indigo-700 bg-indigo-50 hover:bg-indigo-100
                        dark:text-indigo-200 dark:bg-indigo-900/40 dark:hover:bg-indigo-900/60
                        border border-indigo-100 dark:border-indigo-800 transition"
                >
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none">
                        <path d="M4 7H20M4 12H14M4 17H10"
                            stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <span>Manajemen Kuesioner</span>
                </button>
            </div>


            {{-- TABEL --}}
            <div class="overflow-x-auto">
                <table class="min-w-full text-xs lg:text-sm text-left">
                    <thead class="bg-gray-50 dark:bg-gray-900/60 text-gray-500 dark:text-gray-300 uppercase text-[10px] lg:text-[11px]">
                        <tr>
                            <th class="px-4 lg:px-5 py-3 w-12 text-center">No</th>
                            <th class="px-4 lg:px-5 py-3">Pertanyaan</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @forelse ($pertanyaan as $index => $row)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-900/40 transition-colors">

                                {{-- No --}}
                                <td class="px-4 lg:px-5 py-3 text-center text-gray-700 dark:text-gray-200">
                                    {{ $pertanyaan instanceof \Illuminate\Pagination\LengthAwarePaginator
                                        ? $pertanyaan->firstItem() + $index
                                        : $index + 1
                                    }}.
                                </td>

                                {{-- Teks pertanyaan --}}
                                <td class="px-4 lg:px-5 py-3 text-gray-800 dark:text-gray-100">
                                    {{ $row->teks_pertanyaan }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2"
                                    class="px-4 lg:px-5 py-6 text-center text-gray-500 dark:text-gray-400 text-xs">
                                    Belum ada pertanyaan untuk periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION (kalau memang pakai paginate) --}}
            @if ($pertanyaan instanceof \Illuminate\Pagination\LengthAwarePaginator && $pertanyaan->hasPages())
                <div class="px-4 lg:px-5 pb-3 pt-3 border-t border-gray-100 dark:border-gray-800
                            flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3
                            text-[11px] text-gray-500 dark:text-gray-400">

                    <div>
                        Menampilkan
                        <span class="font-semibold text-gray-700 dark:text-gray-200">
                            {{ $pertanyaan->firstItem() }}–{{ $pertanyaan->lastItem() }}
                        </span>
                        dari
                        <span class="font-semibold text-gray-700 dark:text-gray-200">
                            {{ $pertanyaan->total() }}
                        </span>
                        pertanyaan
                    </div>

                    <div class="flex items-center justify-end gap-1">
                        {{-- Prev --}}
                        @if ($pertanyaan->onFirstPage())
                            <span class="px-2.5 py-1.5 rounded-lg border border-gray-200 dark:border-gray-700
                                         text-gray-300 dark:text-gray-500 cursor-not-allowed inline-flex items-center gap-1">
                                ‹ <span>Sebelumnya</span>
                            </span>
                        @else
                            <button
                                type="button"
                                @click="loadKuesioner({{ $pertanyaan->currentPage() - 1 }})"
                                class="px-2.5 py-1.5 rounded-lg border border-gray-200 dark:border-gray-700
                                       bg-white dark:bg-gray-900 text-gray-700 dark:text-gray-200
                                       hover:bg-gray-50 dark:hover:bg-gray-800 inline-flex items-center gap-1"
                            >
                                ‹ <span>Sebelumnya</span>
                            </button>
                        @endif

                        {{-- Numbered pages --}}
                        @foreach ($pertanyaan->getUrlRange(1, $pertanyaan->lastPage()) as $page => $url)
                            @if ($page == $pertanyaan->currentPage())
                                <span class="px-2.5 py-1.5 rounded-lg bg-indigo-600 text-white font-semibold">
                                    {{ $page }}
                                </span>
                            @else
                                <button
                                    type="button"
                                    @click="loadKuesioner({{ $page }})"
                                    class="px-2.5 py-1.5 rounded-lg border border-gray-200 dark:border-gray-700
                                           bg-white dark:bg-gray-900 text-gray-700 dark:text-gray-200
                                           hover:bg-gray-50 dark:hover:bg-gray-800"
                                >
                                    {{ $page }}
                                </button>
                            @endif
                        @endforeach

                        {{-- Next --}}
                        @if ($pertanyaan->hasMorePages())
                            <button
                                type="button"
                                @click="loadKuesioner({{ $pertanyaan->currentPage() + 1 }})"
                                class="px-2.5 py-1.5 rounded-lg border border-gray-200 dark:border-gray-700
                                       bg-white dark:bg-gray-900 text-gray-700 dark:text-gray-200
                                       hover:bg-gray-50 dark:hover:bg-gray-800 inline-flex items-center gap-1"
                            >
                                <span>Berikutnya</span> ›
                            </button>
                        @else
                            <span class="px-2.5 py-1.5 rounded-lg border border-gray-200 dark:border-gray-700
                                         text-gray-300 dark:text-gray-500 cursor-not-allowed inline-flex items-center gap-1">
                                <span>Berikutnya</span> ›
                            </span>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- =========================
        KOLOM KANAN: SUMMARY RESPONDEN
    ========================== --}}
    <div class="w-full lg:w-64 xl:w-72 flex-shrink-0">
        <div class="h-full rounded-2xl border border-indigo-100 dark:border-indigo-900/40
                    bg-indigo-50/70 dark:bg-indigo-950/40 px-4 py-4 flex flex-col justify-between">
            <div>
                <p class="text-[11px] font-medium text-indigo-700 dark:text-indigo-200 uppercase tracking-wide">
                    Total Responden
                </p>
                <p class="mt-0.5 text-[11px] text-indigo-800/80 dark:text-indigo-200/80">
                    Siswa yang sudah mengisi satu set kuesioner lengkap pada periode terpilih.
                </p>
            </div>

            <div class="mt-4 flex flex-col items-center justify-center">
                <div class="relative w-24 h-24 flex items-center justify-center 
                            rounded-full bg-white dark:bg-gray-900
                            ring-4 ring-indigo-200 dark:ring-indigo-900 
                            shadow-md">
                    
                    <span class="text-3xl font-extrabold text-indigo-700 dark:text-indigo-200">
                        {{ $totalResponden ?? 0 }}
                    </span>
                </div>

                <span class="mt-2 text-sm font-medium text-indigo-800/80 dark:text-indigo-200/80">
                    Siswa
                </span>
            </div>


            <div class="mt-4 text-[11px] text-indigo-800/80 dark:text-indigo-200/80">
                <p>
                    Data ini otomatis mengikuti periode yang kamu pilih di atas.
                    Gunakan untuk memantau seberapa banyak siswa yang sudah berpartisipasi.
                </p>
            </div>
        </div>
    </div>
</div>
