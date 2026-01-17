<x-app-layout title="Laporan dan Rekap">
    <div class="py-20 lg:py-10">
        <div class="card-container mx-auto px-3 lg:px-8 space-y-4">

            {{-- HEADER --}}
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
                <div>
                    <h1 class="text-lg lg:text-xl font-semibold text-gray-900 dark:text-gray-100">
                        Laporan Kuesioner Guru
                    </h1>
                    <p class="mt-1 text-xs lg:text-sm text-gray-500 dark:text-gray-400">
                        Rekap hasil penilaian kuesioner berdasarkan periode.
                    </p>
                </div>

                {{-- PILIH PERIODE + EXPORT --}}
                <div class="flex items-center gap-2">
                    <form method="GET" action="{{ route('admin.laporan.kuesioner.index') }}">
                        <select
                            name="periode_id"
                            class="rounded-xl border border-gray-200 dark:border-gray-700
                                bg-white dark:bg-gray-900 text-xs lg:text-sm
                                text-gray-700 dark:text-gray-200 px-7 py-1.5"
                            onchange="this.form.submit()"
                            >
                            @foreach ($periodeList as $p)
                                <option value="{{ $p->id }}"
                                    @selected(optional($periodeDipilih)->id === $p->id)>
                                    {{ $p->nama }}
                                </option>
                            @endforeach
                        </select>
                    </form>

                    @if($periodeDipilih)
                        <a href="{{ route('admin.laporan.kuesioner.export', ['periode_id' => $periodeDipilih->id]) }}"
                        class="inline-flex items-center px-3 py-1.5 rounded-xl text-xs lg:text-sm font-medium
                                bg-emerald-50 text-emerald-700 hover:bg-emerald-100
                                dark:bg-emerald-900/40 dark:text-emerald-200 dark:hover:bg-emerald-900/60">
                            <svg class="w-4 h-4 mr-1" viewBox="0 0 24 24" fill="none">
                                <path d="M7 10L12 15L17 10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M12 4V15" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M5 19H19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Export CSV
                        </a>
                    @endif
                </div>
            </div>

            {{-- CARD RINGKASAN PERIODE --}}
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/70">
                <div class="px-4 lg:px-5 py-3 border-b border-gray-100 dark:border-gray-700/70
                            flex items-center justify-between">
                    <div>
                        <p class="text-[11px] text-gray-500 dark:text-gray-400">
                            Periode dipilih
                        </p>
                        <div class="flex items-center gap-2">
                            {{-- Nama Periode --}}
                            <p class="text-sm font-semibold text-gray-800 dark:text-gray-100">
                                {{ $periodeDipilih?->nama ?? '-' }}
                            </p>

                            {{-- Status Aktif / Non-Aktif --}}
                            @if ($periodeDipilih?->is_aktif)
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full 
                                            bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300 
                                            text-[11px] font-medium">
                                    {{-- ICON CHECK --}}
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
                                    {{-- ICON X --}}
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" stroke="currentColor" fill="none">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 6l8 8M14 6l-8 8" />
                                    </svg>
                                    Non-aktif
                                </span>
                            @endif
                        </div>

                    </div>

                    <div class="text-right">
                        <p class="text-[11px] text-gray-500 dark:text-gray-400">
                            Total responden unik
                        </p>
                        <p class="text-sm font-semibold text-indigo-600 dark:text-indigo-300">
                            {{ $totalRespondenUnik }} siswa
                        </p>
                    </div>
                </div>

                {{-- TABEL REKAP GURU --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full text-xs lg:text-sm text-left">
                        <thead class="bg-gray-50 dark:bg-gray-900/60 text-gray-500 dark:text-gray-300 uppercase text-[10px] lg:text-[11px]">
                            <tr>
                                <th class="px-4 lg:px-5 py-3 w-64">Guru</th>
                                <th class="px-4 lg:px-5 py-3 w-40 text-center">Total responden</th>
                                <th class="px-4 lg:px-5 py-3 w-40 text-center">Total jawaban</th>
                                <th class="px-4 lg:px-5 py-3 w-32 text-right">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700/70">
                            @forelse ($rekapGuru as $row)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-900/40">
                                    <td class="px-4 lg:px-5 py-3 text-gray-800 dark:text-gray-100">
                                        {{ $row->guru->nama_lengkap ?? 'Tanpa guru' }}
                                    </td>
                                    <td class="px-4 lg:px-5 py-3 text-center text-gray-700 dark:text-gray-200">
                                        {{ $row->total_responden }} siswa
                                    </td>
                                    <td class="px-4 lg:px-5 py-3 text-center text-gray-700 dark:text-gray-200">
                                        {{ $row->total_jawaban }} jawaban
                                    </td>
                                    <td class="px-4 lg:px-5 py-3 text-right">
                                        <a href="{{ route('admin.laporan.kuesioner.detail-guru', [$periodeDipilih->id, $row->guru_id]) }}"
                                           class="inline-flex items-center px-3 py-1.5 rounded-lg
                                                  bg-indigo-50 text-indigo-700 hover:bg-indigo-100
                                                  dark:bg-indigo-900/40 dark:text-indigo-200 dark:hover:bg-indigo-900/60
                                                  text-[11px] font-medium">
                                            Lihat detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4"
                                        class="px-4 lg:px-5 py-6 text-center text-gray-500 dark:text-gray-400 text-xs">
                                        Belum ada data kuesioner untuk periode ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
