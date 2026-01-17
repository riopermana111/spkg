<div class="overflow-x-auto">
    <div class="min-w-full inline-block align-middle">
        <table class="min-w-full text-xs lg:text-sm text-left">
            <thead class="min-w-full bg-gray-50 dark:bg-gray-900/60 text-gray-500 dark:text-gray-300 uppercase text-[10px] lg:text-[11px]">
                <tr>
                    <th class="px-4 py-3 font-medium w-28 lg:w-32">NIP</th>
                    <th class="px-4 py-3 font-medium w-48 lg:w-56">Nama</th>
                    <th class="px-4 py-3 font-medium w-40 lg:w-48">Mapel Diampu</th>
                    <th class="px-4 py-3 font-medium w-40 lg:w-48">Kelas Diampu</th>
                    <th class="px-4 py-3 font-medium w-28 lg:w-32">Jenis Kelamin</th>
                    {{-- <th class="px-4 py-3 font-medium w-44 lg:w-56">Alamat</th> --}}
                    <th class="px-4 py-3 font-medium w-32 lg:w-36">Tanggal Lahir</th>
                    <th class="px-4 py-3 font-medium w-32 lg:w-40">No. HP</th>
                    <th class="px-4 py-3 font-medium text-right w-32 lg:w-36">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100 dark:divide-gray-700/70">
                @forelse ($guru as $row)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-900/40">

                        {{-- NIP --}}
                        <td class="px-4 py-3 font-mono text-gray-700 dark:text-gray-200
                                   min-w-[80px] lg:w-32 whitespace-nowrap">
                            {{ $row->nip }}
                        </td>

                        {{-- Nama --}}
                        <td class="px-4 py-3 text-gray-800 dark:text-gray-100
                                   min-w-[140px] lg:w-56 whitespace-nowrap">
                            {{ $row->nama_lengkap }}
                        </td>

                        {{-- Mapel diampu --}}
                        <td class="px-4 py-3 text-gray-700 dark:text-gray-200
                                   min-w-[150px] lg:w-48">
                            @if(is_array($row->pengampu_mata_pelajaran) && count($row->pengampu_mata_pelajaran))
                                {{ implode(', ', $row->pengampu_mata_pelajaran) }}
                            @else
                                -
                            @endif
                        </td>

                        {{-- Kelas yang Diampu --}}
                        <td class="px-4 py-3 text-gray-700 dark:text-gray-200 min-w-[150px] lg:w-48">
                            @php
                                $kelas = $row->kelas_yang_diampu;

                                if (is_array($kelas)) {
                                    $kelasText = implode(', ', $kelas);
                                } elseif (is_string($kelas) && $kelas !== '') {
                                    // data lama yang masih string
                                    $kelasText = $kelas;
                                } else {
                                    $kelasText = '-';
                                }
                            @endphp

                            {{ $kelasText }}
                        </td>


                        {{-- Jenis Kelamin --}}
                        <td class="px-4 py-3 text-gray-700 dark:text-gray-200
                                   min-w-[110px] lg:w-32 whitespace-nowrap">
                            {{ $row->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                        </td>

                        {{-- Alamat --}}
                        {{-- <td class="px-4 py-3 text-gray-700 dark:text-gray-200
                                   min-w-[200px] lg:w-56">
                            {{ $row->alamat ?? '-' }}
                        </td> --}}

                        {{-- Tanggal Lahir --}}
                        <td class="px-4 py-3 text-gray-700 dark:text-gray-200
                                   min-w-[110px] lg:w-36 whitespace-nowrap">
                            {{ $row->tanggal_lahir ? $row->tanggal_lahir->format('d-m-Y') : '-' }}
                        </td>

                        {{-- No HP --}}
                        <td class="px-4 py-3 text-gray-700 dark:text-gray-200
                                   min-w-[110px] lg:w-40 whitespace-nowrap">
                            {{ $row->no_hp ?? '-' }}
                        </td>

                        {{-- Aksi --}}
                        <td class="px-4 py-3 text-right
                                   min-w-[100px] lg:w-36 whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">

                                {{-- Tombol Edit --}}
                                <button
                                    type="button"
                                     @click.prevent="openEdit({
                                        id: {{ $row->id }},
                                        nip: @js($row->nip),
                                        nama_lengkap: @js($row->nama_lengkap),
                                        tanggal_lahir: '{{ $row->tanggal_lahir?->format('Y-m-d') }}',
                                        alamat: @js($row->alamat),
                                        jenis_kelamin: @js($row->jenis_kelamin),
                                        no_hp: @js($row->no_hp),
                                        pengampu_mata_pelajaran: @js($row->pengampu_mata_pelajaran ?? []),
                                        kelas_yang_diampu: @js($row->kelas_yang_diampu ?? ''),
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

                                {{-- Tombol Hapus --}}
                                <button
                                    type="button"
                                    @click="openDelete(
                                        @js(route('admin.guru.destroy', $row)),
                                        @js($row->nama_lengkap)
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
                        <td colspan="8"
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
            @if (method_exists($guru, 'total'))
                Menampilkan
                <span class="font-semibold text-gray-700 dark:text-gray-200">
                    {{ $guru->firstItem() }}–{{ $guru->lastItem() }}
                </span>
                dari
                <span class="font-semibold text-gray-700 dark:text-gray-200">
                    {{ $guru->total() }}
                </span>
                guru
            @else
                Menampilkan {{ $guru->count() }} guru
            @endif
        </div>
    </div>

    @if ($guru instanceof \Illuminate\Pagination\LengthAwarePaginator && $guru->hasPages())
        <div class="w-full lg:w-auto">
            {{-- MOBILE --}}
            <div class="flex lg:hidden items-center justify-between gap-2">
                @if ($guru->onFirstPage())
                    <span class="px-2.5 py-1.5 rounded-lg border border-gray-200 dark:border-gray-700
                                 text-gray-300 dark:text-gray-500 cursor-not-allowed inline-flex items-center justify-center w-10">
                        ‹
                    </span>
                @else
                    <button
                        type="button"
                        @click="liveSearch({{ $guru->currentPage() - 1 }})"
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
                        {{ $guru->currentPage() }}
                    </span>
                    /
                    <span class="font-semibold text-gray-700 dark:text-gray-200">
                        {{ $guru->lastPage() }}
                    </span>
                </span>

                @if ($guru->hasMorePages())
                    <button
                        type="button"
                        @click="liveSearch({{ $guru->currentPage() + 1 }})"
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
                @if ($guru->onFirstPage())
                    <span class="px-2.5 py-1.5 rounded-lg border border-gray-200 dark:border-gray-700
                                 text-gray-300 dark:text-gray-500 cursor-not-allowed inline-flex items-center gap-1">
                        <span class="text-xs">‹</span>
                        <span>Sebelumnya</span>
                    </span>
                @else
                    <button
                        type="button"
                        @click="liveSearch({{ $guru->currentPage() - 1 }})"
                        class="px-2.5 py-1.5 rounded-lg border border-gray-200 dark:border-gray-700
                               bg-white dark:bg-gray-900 text-gray-700 dark:text-gray-200
                               hover:bg-gray-50 dark:hover:bg-gray-800 inline-flex items-center gap-1"
                    >
                        <span class="text-xs">‹</span>
                        <span>Sebelumnya</span>
                    </button>
                @endif

                @foreach ($guru->getUrlRange(1, $guru->lastPage()) as $page => $url)
                    @if ($page == $guru->currentPage())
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

                @if ($guru->hasMorePages())
                    <button
                        type="button"
                        @click="liveSearch({{ $guru->currentPage() + 1 }})"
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
