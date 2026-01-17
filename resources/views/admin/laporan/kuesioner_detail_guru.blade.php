<x-app-layout title="Detail Laporan Per Guru">
    <div class="py-20 lg:py-10">
        <div class="card-container mx-auto px-3 lg:px-8 space-y-4">

            {{-- HEADER --}}
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
                <div>
                    <h1 class="text-lg lg:text-xl font-semibold text-gray-900 dark:text-gray-100">
                        Detail Jawaban Kuesioner
                    </h1>
                    <p class="mt-1 text-xs lg:text-sm text-gray-500 dark:text-gray-400">
                        Periode {{ $periode->nama }} &middot; Guru: {{ $guru->nama_lengkap }}
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.laporan.kuesioner.index', ['periode_id' => $periode->id]) }}"
                    class="inline-flex items-center px-3 py-1.5 rounded-xl border text-xs lg:text-sm
                            border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-300
                            hover:bg-gray-50 dark:hover:bg-gray-800">
                        ‹ Rekap
                    </a>

                    <a href="{{ route('admin.laporan.kuesioner.detail-export', [$periode->id, $guru->id]) }}"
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
                </div>
            </div>

            {{-- LOOP PERTANYAAN --}}
            @forelse ($groupedJawaban as $pertanyaanId => $listJawaban)
                @php
                    /** @var \App\Models\KuesionerPertanyaan $pertanyaan */
                    $pertanyaan = $listJawaban->first()->pertanyaan;
                @endphp

                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/70">
                    <div class="px-4 lg:px-5 py-3 border-b border-gray-100 dark:border-gray-700/70">
                        <p class="text-[11px] font-semibold text-gray-500 dark:text-gray-400 uppercase">
                            Pertanyaan
                        </p>
                        <p class="mt-1 text-xs lg:text-sm text-gray-800 dark:text-gray-100">
                            {{ $pertanyaan->teks_pertanyaan ?? '-' }}
                        </p>
                    </div>

                    <div class="px-4 lg:px-5 py-3 overflow-x-auto">
                        <table class="min-w-full text-xs lg:text-sm text-left">
                            <thead class="bg-gray-50 dark:bg-gray-900/60 text-gray-500 dark:text-gray-300 uppercase text-[10px] lg:text-[11px]">
                                <tr>
                                    <th class="px-3 py-2 w-32">Responden</th>
                                    <th class="px-3 py-2 w-32">NISN</th>
                                    <th class="px-3 py-2 w-20">Kelas</th>
                                    <th class="px-3 py-2">Jawaban</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-700/70">
                                @foreach ($listJawaban as $jawab)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-900/40">
                                        <td class="px-3 py-2 text-gray-700 dark:text-gray-200 whitespace-nowrap">
                                            {{-- ANONIM --}}
                                            {{ $labelResponden[$jawab->siswa_id] ?? 'Siswa ?' }}
                                        </td>
                                        <td class="px-3 py-2 text-gray-700 dark:text-gray-300 whitespace-nowrap">
                                            {{ $jawab->siswa->nis ?? '-' }}
                                        </td>
                                        {{-- Kelas Responden --}}
                                        <td class="px-3 py-2 text-gray-700 dark:text-gray-300 whitespace-nowrap">
                                            {{ $jawab->siswa->kelas ?? '-' }}
                                        </td>
                                        <td class="px-3 py-2 text-gray-800 dark:text-gray-100">
                                            {{ $jawab->jawaban_teks }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @empty
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/70">
                    <div class="px-4 lg:px-5 py-6 text-center text-gray-500 dark:text-gray-400 text-xs">
                        Belum ada jawaban kuesioner untuk guru ini pada periode {{ $periode->nama }}.
                    </div>
                </div>
            @endforelse

        </div>
    </div>
</x-app-layout>
