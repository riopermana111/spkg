<div class="overflow-x-auto">
    <div class="min-w-full inline-block align-middle">
        <table class="min-w-full text-xs lg:text-sm text-left">
            <thead class="bg-gray-50 dark:bg-gray-900/60 text-gray-500 dark:text-gray-300 uppercase text-[10px] lg:text-[11px]">
                <tr>
                    <th class="px-4 py-3 font-medium w-40 lg:w-48">Nama Periode</th>
                    <th class="px-4 py-3 font-medium w-32 lg:w-36">Tahun Ajaran</th>
                    <th class="px-4 py-3 font-medium w-24 lg:w-28">Semester</th>
                    <th class="px-4 py-3 font-medium w-32 lg:w-40">Tgl Mulai</th>
                    <th class="px-4 py-3 font-medium w-32 lg:w-40">Tgl Selesai</th>
                    <th class="px-4 py-3 font-medium w-24 lg:w-28">Aktif</th>
                    <th class="px-4 py-3 font-medium text-right w-32 lg:w-36">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100 dark:divide-gray-700/70">
                @forelse ($periode as $row)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-900/40">
                        <td class="px-4 py-3 text-gray-800 dark:text-gray-100 min-w-[150px] lg:w-48 whitespace-nowrap">
                            {{ $row->nama }}
                        </td>

                        <td class="px-4 py-3 text-gray-700 dark:text-gray-200 min-w-[100px] lg:w-36 whitespace-nowrap">
                            {{ $row->tahun_ajaran }}
                        </td>

                        <td class="px-4 py-3 text-gray-700 dark:text-gray-200 min-w-[80px] lg:w-28 whitespace-nowrap">
                            {{ ucfirst($row->semester) }}
                        </td>

                        <td class="px-4 py-3 text-gray-700 dark:text-gray-200 min-w-[110px] lg:w-40 whitespace-nowrap">
                            {{ $row->tanggal_mulai ? $row->tanggal_mulai->format('d-m-Y') : '-' }}
                        </td>

                        <td class="px-4 py-3 text-gray-700 dark:text-gray-200 min-w-[110px] lg:w-40 whitespace-nowrap">
                            {{ $row->tanggal_selesai ? $row->tanggal_selesai->format('d-m-Y') : '-' }}
                        </td>

                        <td class="px-4 py-3 text-gray-700 dark:text-gray-200 min-w-[80px] lg:w-28 whitespace-nowrap">
                            @if($row->is_aktif_auto)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-[11px]">
                                    Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-gray-100 text-gray-500 text-[11px]">
                                    Non-aktif
                                </span>
                            @endif
                        </td>

                        <td class="px-4 py-3 text-right min-w-[100px] lg:w-36 whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                {{-- <button
                                        type="button"
                                        @click="selectPeriode(@js([
                                            'id'           => $row->id,
                                            'nama'         => $row->nama,
                                            'tahun_ajaran' => $row->tahun_ajaran,
                                            'semester'     => $row->semester,
                                        ]))"
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg
                                            bg-indigo-50 text-indigo-600 hover:bg-indigo-100
                                            dark:bg-indigo-900/30 dark:text-indigo-300 dark:hover:bg-indigo-900/50
                                            text-[11px] font-medium transition"
                                        >
                                        Lihat Kuesioner
                                </button> --}}


                                <button
                                    type="button"
                                    @click.prevent="openEdit({
                                        id: {{ $row->id }},
                                        tahun_ajaran: @js($row->tahun_ajaran),
                                        semester: @js($row->semester),
                                        is_aktif: @js($row->is_aktif),
                                        tanggal_mulai: '{{ $row->tanggal_mulai?->format('Y-m-d') }}',
                                        tanggal_selesai: '{{ $row->tanggal_selesai?->format('Y-m-d') }}',
                                    })"
                                    class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg
                                           bg-indigo-50 text-indigo-600 hover:bg-indigo-100
                                           dark:bg-indigo-900/30 dark:text-indigo-300 dark:hover:bg-indigo-900/50
                                           text-[11px] font-medium transition"
                                >
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                              d="M12 20h9M16.5 3.5l4 4L7 21H3v-4L16.5 3.5z"/>
                                    </svg>
                                    Edit
                                </button>

                                <button
                                    type="button"
                                    @click="openDelete(
                                        @js(route('admin.periode.destroy', $row)),
                                        @js($row->nama)
                                    )"
                                    class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg
                                           bg-red-50 text-red-600 hover:bg-red-100
                                           dark:bg-red-900/30 dark:text-red-300 dark:hover:bg-red-900/50
                                           text-[11px] font-medium transition"
                                >
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7h6m2 0H7m3-3h4l1 3z"/>
                                    </svg>
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7"
                            class="px-4 py-6 text-center text-gray-500 dark:text-gray-400 text-xs">
                            Tidak ada data.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Pagination + per page --}}
<div class="px-4 lg:px-5 py-3 border-t border-gray-100 dark:border-gray-700/70
            flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3
            text-[11px] text-gray-500 dark:text-gray-400">

    <div class="flex flex-col sm:flex-row flex-wrap items-start sm:items-center gap-2 sm:gap-3">
        <div class="flex items-center gap-2">
            <span class="text-[11px]">Baris per halaman:</span>
            <select
                x-model="perPage"
                @change="changePerPage()"
                class="rounded-lg border border-gray-200 dark:border-gray-600
                       bg-white dark:bg-gray-900 text-gray-700 dark:text-gray-200
                       px-7 lg:px-4 py-1 text-[11px] focus:outline-none focus:ring-1
                       focus:ring-indigo-500 focus:border-indigo-500"
            >
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
                <option value="100">100</option>
            </select>
        </div>

        <div class="text-[11px]">
            @if (method_exists($periode, 'total'))
                Menampilkan
                <span class="font-semibold text-gray-700 dark:text-gray-200">
                    {{ $periode->firstItem() }}–{{ $periode->lastItem() }}
                </span>
                dari
                <span class="font-semibold text-gray-700 dark:text-gray-200">
                    {{ $periode->total() }}
                </span>
                periode
            @else
                Menampilkan {{ $periode->count() }} periode
            @endif
        </div>
    </div>

    @if ($periode instanceof \Illuminate\Pagination\LengthAwarePaginator && $periode->hasPages())
        <div class="w-full lg:w-auto">
            {{-- MOBILE --}}
            <div class="flex lg:hidden items-center justify-between gap-2">
                @if ($periode->onFirstPage())
                    <span class="px-2.5 py-1.5 rounded-lg border border-gray-200 dark:border-gray-700
                                 text-gray-300 dark:text-gray-500 cursor-not-allowed inline-flex items-center justify-center w-10">
                        ‹
                    </span>
                @else
                    <button
                        type="button"
                        @click="liveSearch({{ $periode->currentPage() - 1 }})"
                        class="px-2.5 py-1.5 rounded-lg border border-gray-200 dark:border-gray-700
                               bg-white dark:bg-gray-900 text-gray-700 dark:text-gray-200
                               hover:bg-gray-50 dark:hover:bg-gray-800 inline-flex items-center justify-center w-10"
                    >
                        ‹
                    </button>
                @endif

                <span class="flex-1 text-center">
                    Halaman
                    <span class="font-semibold text-gray-700 dark:text-gray-200">
                        {{ $periode->currentPage() }}
                    </span>
                    /
                    <span class="font-semibold text-gray-700 dark:text-gray-200">
                        {{ $periode->lastPage() }}
                    </span>
                </span>

                @if ($periode->hasMorePages())
                    <button
                        type="button"
                        @click="liveSearch({{ $periode->currentPage() + 1 }})"
                        class="px-2.5 py-1.5 rounded-lg border border-gray-200 dark:border-gray-700
                               bg-white dark:bg-gray-900 text-gray-700 dark:text-gray-200
                               hover:bg-gray-50 dark:hover:bg-gray-800 inline-flex items-center justify-center w-10"
                    >
                        ›
                    </button>
                @else
                    <span class="px-2.5 py-1.5 rounded-lg border border-gray-200 dark:border-gray-700
                                 text-gray-300 dark:text-gray-500 cursor-not-allowed inline-flex items-center justify-center w-10">
                        ›
                    </span>
                @endif
            </div>

            {{-- DESKTOP --}}
            <div class="hidden lg:flex items-center justify-end gap-1">
                @if ($periode->onFirstPage())
                    <span class="px-2.5 py-1.5 rounded-lg border border-gray-200 dark:border-gray-700
                                 text-gray-300 dark:text-gray-500 cursor-not-allowed inline-flex items-center gap-1">
                        <span class="text-xs">‹</span>
                        <span>Sebelumnya</span>
                    </span>
                @else
                    <button
                        type="button"
                        @click="liveSearch({{ $periode->currentPage() - 1 }})"
                        class="px-2.5 py-1.5 rounded-lg border border-gray-200 dark:border-gray-700
                               bg-white dark:bg-gray-900 text-gray-700 dark:text-gray-200
                               hover:bg-gray-50 dark:hover:bg-gray-800 inline-flex items-center gap-1"
                    >
                        <span class="text-xs">‹</span>
                        <span>Sebelumnya</span>
                    </button>
                @endif

                @foreach ($periode->getUrlRange(1, $periode->lastPage()) as $page => $url)
                    @if ($page == $periode->currentPage())
                        <span class="px-2.5 py-1.5 rounded-lg bg-indigo-600 text-white font-semibold">
                            {{ $page }}
                        </span>
                    @else
                        <button
                            type="button"
                            @click="liveSearch({{ $page }})"
                            class="px-2.5 py-1.5 rounded-lg border border-gray-200 dark:border-gray-700
                                   bg-white dark:bg-gray-900 text-gray-700 dark:text-gray-200
                                   hover:bg-gray-50 dark:hover:bg-gray-800"
                        >
                            {{ $page }}
                        </button>
                    @endif
                @endforeach

                @if ($periode->hasMorePages())
                    <button
                        type="button"
                        @click="liveSearch({{ $periode->currentPage() + 1 }})"
                        class="px-2.5 py-1.5 rounded-lg border border-gray-200 dark:border-gray-700
                               bg-white dark:bg-gray-900 text-gray-700 dark:text-gray-200
                               hover:bg-gray-50 dark:hover:bg-gray-800 inline-flex items-center gap-1"
                    >
                        <span>Berikutnya</span>
                        <span class="text-xs">›</span>
                    </button>
                @else
                    <span class="px-2.5 py-1.5 rounded-lg border border-gray-200 dark:border-gray-700
                                 text-gray-300 dark:text-gray-500 cursor-not-allowed inline-flex items-center gap-1">
                        <span>Berikutnya</span>
                        <span class="text-xs">›</span>
                    </span>
                @endif
            </div>
        </div>
    @endif
</div>
