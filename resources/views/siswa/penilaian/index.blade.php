<x-app-layout title="Penilaian Guru">
    <div class="py-20 lg:py-10">
        @php
            $alpineState = [
                'showModal'     => $errors->any(),          // kalau ada error validasi → modal kebuka
                'modalGuruId'   => old('guru_id'),
                'modalGuruNama' => old('guru_nama'),

                // kalau mau pakai alert sukses/gagal
                'showAlert'     => session()->has('success') || session()->has('error'),
                'alertType'     => session()->has('success') ? 'success' : 'error',
                'alertTitle'    => session()->has('success') ? 'Penilaian Berhasil!' : 'Gagal Menyimpan!',
                'alertMessage'  => session('success') ?? session('error'),
            ];
        @endphp

        <div class="card-container mx-auto px-3 lg:px-8 space-y-6"
             x-data='@json($alpineState)'
        >

            @php
                $siswaName = $siswa->nama_lengkap ?? $user->name ?? 'Siswa';
                $kelas     = $siswa->kelas ?? null;

                // $selectedPeriode dikirim dari controller, bisa null jika tidak ada periode aktif
                $periode        = $selectedPeriode;
                $selectedNama   = $periode?->nama ?? 'Belum ada periode aktif';
                $selectedIsAktif = (bool) ($periode->is_aktif ?? false);
                $selectedMulai  = $periode->tanggal_mulai ?? null;
                $selectedSelesai = $periode->tanggal_selesai ?? null;
            @endphp



            {{-- HEADER --}}
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div class="space-y-1">
                    <p class="text-[11px] font-semibold tracking-wide uppercase text-indigo-500 dark:text-indigo-300">
                        Penilaian Guru
                    </p>
                    <h1 class="text-xl lg:text-2xl font-bold text-gray-900 dark:text-gray-100">
                        Pilih guru yang ingin kamu nilai
                    </h1>
                    <p class="text-xs lg:text-sm text-gray-500 dark:text-gray-400">
                        Kamu bisa mengisi penilaian untuk guru-guru yang mengajar di kelasmu.
                        Setiap guru hanya bisa dinilai satu kali per periode.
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

            {{-- FILTER PERIODE --}}
            @php
                // $selectedPeriode sudah kamu siapkan dari controller sebagai periode aktif
                $selectedNama    = $selectedPeriode->nama ?? 'Tidak ada periode aktif';
                $selectedIsAktif = (bool) ($selectedPeriode->is_aktif ?? false);
                $selectedMulai   = $selectedPeriode->tanggal_mulai ?? null;
                $selectedSelesai = $selectedPeriode->tanggal_selesai ?? null;
            @endphp

            {{-- INFO PERIODE (SISWA TIDAK BISA MENGGANTI) --}}
            <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-4 lg:p-5 shadow-sm">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 lg:gap-6">

                    {{-- Periode penilaian (readonly) --}}
                    <div class="w-full max-w-sm">
                        <label class="block text-[11px] font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                            Periode Penilaian
                        </label>

                        <div class="rounded-xl border border-gray-300 dark:border-gray-700
                                    bg-gray-50 dark:bg-gray-800/70
                                    text-xs px-3 py-2.5 text-gray-800 dark:text-gray-100
                                    cursor-not-allowed select-none">
                            {{ $selectedNama }}
                        </div>

                        <p class="mt-1 text-[10px] text-gray-400 dark:text-gray-500">
                            Periode penilaian ditentukan oleh admin. Kamu hanya dapat mengisi kuesioner pada periode yang aktif.
                        </p>
                    </div>

                    {{-- Status + masa aktif --}}
                    <div class="w-full lg:w-auto lg:ml-auto">
                        <div class="rounded-xl bg-gray-50 dark:bg-gray-800/70 border border-gray-200 dark:border-gray-700 px-3.5 py-2.5 space-y-1.5">
                            {{-- <p class="text-[11px] text-gray-500 dark:text-gray-400 flex items-center justify-between gap-2">
                                <span>Periode aktif saat ini:</span>
                                <span class="font-semibold text-gray-800 dark:text-gray-100">
                                    {{ $selectedNama }}
                                </span>
                            </p> --}}

                            <p class="text-[11px] text-gray-500 dark:text-gray-400 flex items-center justify-between gap-2">
                                <span>Status:</span>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold
                                    {{ $selectedIsAktif
                                        ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300'
                                        : 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-300' }}">
                                    {{ $selectedIsAktif ? 'Aktif' : 'Non-aktif' }}
                                </span>
                            </p>

                            <p class="text-[11px] text-gray-500 dark:text-gray-400 flex items-center justify-between gap-2">
                                <span>Masa aktif kuesioner:</span>
                                <span class="font-medium text-gray-800 dark:text-gray-100">
                                    @if($selectedMulai || $selectedSelesai)
                                        {{ $selectedMulai?->format('d M Y') ?? '-' }}
                                        &nbsp;–&nbsp;
                                        {{ $selectedSelesai?->format('d M Y') ?? '-' }}
                                    @else
                                        -
                                    @endif
                                </span>
                            </p>
                        </div>
                    </div>

                </div>
            </div>



            {{-- DAFTAR GURU --}}
            <div class="space-y-3">
                @foreach($gurus as $guruItem)
                    @php
                        $sudahIsi = $jawabanPeriode
                            ->where('guru_id', $guruItem->id)
                            ->isNotEmpty();
                    @endphp

                    <div class="rounded-2xl border border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 p-4 lg:p-5 shadow-sm hover:shadow-md transition flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-full bg-gray-100 dark:bg-gray-800 flex items-center justify-center text-xs font-semibold text-gray-500 dark:text-gray-300">
                                {{ strtoupper(Str::substr($guruItem->nama_lengkap ?? 'G', 0, 1)) }}
                            </div>
                            <div class="space-y-0.5">
                                <p class="text-sm font-semibold text-gray-900 dark:text-gray-100">
                                    {{ $guruItem->nama_lengkap ?? 'Nama guru' }}
                                </p>
                                <p class="text-[11px] text-gray-500 dark:text-gray-400">
                                    Guru
                                    @if($guruItem->pengampu_mata_pelajaran)
                                        • {{ is_array($guruItem->pengampu_mata_pelajaran)
                                                ? implode(', ', $guruItem->pengampu_mata_pelajaran)
                                                : $guruItem->pengampu_mata_pelajaran }}
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 lg:gap-4">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold
                                {{ $sudahIsi
                                    ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300'
                                    : 'bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300' }}">
                                {{ $sudahIsi ? 'Sudah dinilai' : 'Belum dinilai' }}
                            </span>

                            @if(!$sudahIsi && $selectedPeriode && $selectedPeriode->is_aktif)
                                <button
                                    type="button"
                                    @click="
                                        modalGuruId   = {{ $guruItem->id }};
                                        modalGuruNama = @js($guruItem->nama_lengkap);
                                        showModal     = true;
                                    "
                                    class="inline-flex items-center gap-1.5 rounded-xl
                                        bg-indigo-600 text-white hover:bg-indigo-700
                                        px-3 py-1.5 text-[11px] font-semibold shadow-sm"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                            d="M12 4v16m8-8H4" />
                                    </svg>
                                    Isi penilaian
                                </button>
                            @else
                                <button
                                    type="button"
                                    class="inline-flex items-center gap-1.5 rounded-xl
                                        bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-300
                                        px-3 py-1.5 text-[11px] font-semibold cursor-not-allowed"
                                    disabled
                                >
                                    @if(!$selectedPeriode || !$selectedPeriode->is_aktif)
                                        Kuesioner non-aktif
                                    @else
                                        Terima Kasih!
                                    @endif
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- MODAL ISI KUESIONER --}}
            <template x-teleport="body">
                <div
                    x-show="showModal"
                    x-cloak
                    class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm"
                >
                    <div
                        @click.outside="showModal = false"
                        class="w-full max-w-2xl mx-4 bg-white dark:bg-gray-900 rounded-2xl shadow-xl
                            border border-gray-200 dark:border-gray-700 max-h-[85vh] overflow-y-auto"
                    >
                        {{-- Header --}}
                        <div class="px-4 sm:px-5 pt-4 pb-3 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-wide text-indigo-500 dark:text-indigo-300">
                                    Kuesioner Penilaian Guru
                                </p>
                                <h3 class="text-sm sm:text-base font-semibold text-gray-900 dark:text-gray-100" x-text="modalGuruNama || 'Guru'"></h3>
                                @if($selectedPeriode)
                                    <p class="text-[11px] text-gray-500 dark:text-gray-400 mt-0.5">
                                        Periode: {{ $selectedPeriode->nama }}
                                    </p>
                                @endif
                            </div>
                            <button
                                type="button"
                                @click="showModal = false"
                                class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"
                            >
                                ✕
                            </button>
                        </div>

                        {{-- Body + Form --}}
                        <form method="POST" action="{{ route('siswa.penilaian.store') }}" class="px-4 sm:px-5 py-4 space-y-4">
                            @csrf

                            {{-- hidden field untuk backend --}}
                            @if($selectedPeriode)
                                <input type="hidden" name="periode_id" value="{{ $selectedPeriode->id }}">
                            @endif

                            <input type="hidden" name="guru_id" x-model="modalGuruId">

                            {{-- simpan nama guru untuk open ulang modal ketika error --}}
                            <input type="hidden" name="guru_nama" x-model="modalGuruNama">

                            <p class="text-[11px] text-gray-500 dark:text-gray-400">
                                Jawabanmu bersifat anonim. Tuliskan pendapatmu dengan jujur dan sopan.
                            </p>

                            @if($pertanyaans->isEmpty())
                                <div class="rounded-xl border border-dashed border-gray-300 dark:border-gray-700 px-3 py-4 text-center">
                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                        Belum ada pertanyaan yang ditetapkan untuk periode ini.
                                    </p>
                                </div>
                            @else
                                <div class="space-y-3">
                                    @foreach($pertanyaans as $index => $q)
                                        @php
                                            $errorKey = 'jawaban.' . $q->id;
                                            $hasError = $errors->has($errorKey);
                                            $errorMsg = $errors->first($errorKey);
                                        @endphp

                                        <div
                                            class="rounded-xl border border-gray-100 dark:border-gray-800 bg-gray-50/80 dark:bg-gray-900/70 px-3 py-3"
                                            x-data="{ hasError: {{ $hasError ? 'true' : 'false' }} }"
                                        >
                                            <p class="text-[11px] font-semibold text-gray-800 dark:text-gray-100 mb-1.5">
                                                {{ $index + 1 }}. {{ $q->teks_pertanyaan }}
                                            </p>

                                            <textarea
                                                name="jawaban[{{ $q->id }}]"
                                                rows="2"
                                                class="w-full rounded-lg border border-gray-300 dark:border-gray-700
                                                    bg-white dark:bg-gray-900 text-xs px-3 py-2
                                                    focus:ring-2 focus:ring-indigo-500/30 focus:border-indigo-500
                                                    text-gray-800 dark:text-gray-100"
                                                :class="hasError ? 'border-red-500 dark:border-red-500 focus:ring-red-500/30 focus:border-red-500' : ''"
                                                placeholder="Tulis jawabanmu di sini..."
                                                required
                                                @input="hasError = false"   {{-- begitu user ngetik lagi, error-nya hilang --}}
                                            >{{ old('jawaban.' . $q->id) }}</textarea>

                                            {{-- pesan error dari Laravel, cuma di-show kalau hasError = true --}}
                                            <p
                                                x-show="hasError"
                                                x-cloak
                                                class="text-[11px] text-red-600 dark:text-red-400 mt-0.5"
                                            >
                                                {{ $errorMsg ?: 'Terdapat kata yang tidak boleh digunakan dalam jawaban ini. Silakan gunakan bahasa yang lebih sopan.' }}
                                            </p>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <div class="pt-2 flex items-center justify-end gap-2">
                                <button
                                    type="button"
                                    @click="showModal = false"
                                    class="px-4 py-2 rounded-xl border border-gray-300 dark:border-gray-700 text-xs font-medium
                                        text-gray-600 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800"
                                >
                                    Batal
                                </button>
                                <button
                                    type="submit"
                                    class="px-4 py-2 rounded-xl bg-indigo-600 text-xs font-semibold text-white
                                        hover:bg-indigo-700 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-1"
                                    @if($pertanyaans->isEmpty()) disabled @endif
                                >
                                    Kirim Penilaian
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </template>

            {{-- MODAL NOTIFIKASI BERHASIL / GAGAL --}}
            <template x-teleport="body">
                <div
                    x-show="showAlert"
                    x-cloak
                    class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm"
                    x-transition.opacity
                >
                    <div
                        @click.stop
                        class="w-full max-w-lg mx-4 bg-white dark:bg-gray-900 rounded-2xl shadow-xl
                            border border-gray-100 dark:border-gray-700"
                        x-transition.scale
                    >
                        <div class="px-4 sm:px-5 py-4 flex items-start gap-3">

                            {{-- Icon --}}
                            <div
                                class="mt-0.5 flex-shrink-0 rounded-full p-2"
                                :class="alertType === 'success'
                                    ? 'bg-emerald-100 text-emerald-600 dark:bg-emerald-900/40 dark:text-emerald-300'
                                    : 'bg-red-100 text-red-600 dark:bg-red-900/40 dark:text-red-300'"
                            >
                                <svg x-show="alertType === 'success'" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>

                                <svg x-show="alertType === 'error'" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v4m0 4h.01M4.93 4.93l14.14 14.14M12 3a9 9 0 100 18 9 9 0 000-18z" />
                                </svg>
                            </div>

                            {{-- Text --}}
                            <div class="flex-1">
                                <h3
                                    class="text-xs sm:text-sm font-semibold"
                                    :class="alertType === 'success'
                                        ? 'text-emerald-700 dark:text-emerald-300'
                                        : 'text-red-700 dark:text-red-300'"
                                >
                                    <span x-text="alertTitle"></span>
                                </h3>

                                <p class="mt-1 text-[11px] sm:text-xs text-gray-600 dark:text-gray-300"
                                x-text="alertMessage"></p>
                            </div>

                            {{-- Close --}}
                            <button
                                type="button"
                                class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300"
                                @click="showAlert = false"
                            >
                                ✕
                            </button>
                        </div>

                        <div class="px-4 sm:px-5 pb-3 flex justify-end">
                            <button
                                type="button"
                                class="px-3 py-1.5 rounded-lg text-xs sm:text-sm font-medium
                                    bg-gray-100 text-gray-700 hover:bg-gray-200
                                    dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700"
                                @click="showAlert = false"
                            >
                                Oke, mengerti
                            </button>
                        </div>
                    </div>
                </div>
            </template>

        </div>
    </div>
</x-app-layout>
