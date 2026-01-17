<x-app-layout title="Manajemen Periode Dan Kuesioner">
    <div class="py-20 lg:py-10">
        <div 
            x-data="periodePage({
                success: @js(session('success')),
                error: @js(session('error')),
                hasErrors: @js($errors->any()),
                serverErrors: @js($errors->toArray()),
                oldForm: @js(old()),
                periodeAktif: @js($periodeAktif ? [
                    'id'           => $periodeAktif->id,
                    'nama'         => $periodeAktif->nama,
                    'tahun_ajaran' => $periodeAktif->tahun_ajaran,
                    'semester'     => $periodeAktif->semester,
                ] : null),
            })"
            x-init="init()"
            class="card-container lg:w-full mx-auto px-3 lg:px-8 space-y-6"
        >
            {{-- Header --}}
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
                <div>
                    <h1 class="text-lg lg:text-xl font-semibold text-gray-900 dark:text-gray-100">
                        Manajemen Periode & Kuesioner
                    </h1>
                    <p class="mt-1 text-xs lg:text-sm text-gray-500 dark:text-gray-400">
                        Kelola periode tahun ajaran, semester, dan pertanyaan kuesioner dalam satu tempat.
                    </p>
                </div>

                <div class="flex flex-row sm:items-center gap-2 sm:gap-3">
                    {{-- Filter --}}
                    <button
                        type="button"
                        @click="showFilter = true"
                        class="inline-flex items-center px-3 py-2 rounded-xl border text-xs sm:text-sm font-medium
                            border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-300
                            hover:bg-gray-50 dark:hover:bg-gray-800"
                    >
                        <svg class="w-4 h-4 mr-1.5" viewBox="0 0 24 24" fill="none">
                            <path d="M4 5H20L14 11V18L10 20V11L4 5Z"
                                stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        Filter
                    </button>

                    {{-- Tambah Periode & Kuesioner --}}
                    <button
                        type="button"
                        @click="openCreate()"
                        class="inline-flex items-center justify-center
                            w-full lg:w-auto px-3 lg:px-4 py-2 rounded-xl text-xs lg:text-sm font-semibold
                            text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm"
                    >
                        <svg class="w-4 h-4 mr-1.5" viewBox="0 0 24 24" fill="none">
                            <path d="M12 5V19M5 12H19" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                        Tambah Periode & Kuesioner
                    </button>
                </div>
            </div>


            {{-- Card Periode --}}
            <div class="max-w-full bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/70">
                <div class="px-4 lg:px-5 py-3 border-b border-gray-100 dark:border-gray-700/70">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
                        <div>
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">
                                Data Periode
                            </p>
                            <p class="text-[11px] lg:text-xs text-gray-400 dark:text-gray-500">
                                Daftar periode tahun ajaran dan semester.
                            </p>
                        </div>

                        <div class="w-full lg:w-auto">
                            <div class="flex flex-col lg:flex-row items-stretch lg:items-end gap-2">

                                {{-- Chip filter semester --}}
                                <div
                                    x-show="hasActiveFilter()"
                                    x-cloak
                                    class="flex flex-wrap justify-start lg:justify-end gap-1.5 text-[11px]"
                                >
                                    <template x-if="filters.semester">
                                        <div class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full
                                                    bg-indigo-50 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-200
                                                    border border-indigo-100 dark:border-indigo-800">
                                            <span class="font-medium" x-text="`Semester: ${filters.semester}`"></span>
                                            <button type="button"
                                                    @click="clearFilter('semester')"
                                                    class="ml-0.5 leading-none text-[10px] hover:text-indigo-900 dark:hover:text-white">
                                                ✕
                                            </button>
                                        </div>
                                    </template>
                                </div>

                                {{-- Search --}}
                                <div class="relative w-full lg:w-64">
                                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center">
                                        <svg class="w-4 h-4 text-gray-400" viewBox="0 0 24 24" fill="none">
                                            <circle cx="11" cy="11" r="6" stroke="currentColor" stroke-width="2"/>
                                            <path d="M16 16L20 20" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round"/>
                                        </svg>
                                    </span>
                                    <input
                                        type="text"
                                        placeholder="Cari tahun ajaran / nama periode..."
                                        x-model.debounce.400ms="search"
                                        class="block w-full pl-9 pr-3 py-1.5 rounded-lg border text-xs
                                            border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900
                                            text-gray-700 dark:text-gray-200 placeholder:text-gray-400
                                            focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500"
                                    >
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tabel + pagination --}}
                <div id="table-wrapper" class="w-full px-2 pb-2 lg:px-5 lg:pb-4">
                    @include('admin.periode.partials.table', ['periode' => $periode])
                </div>
            </div>

            {{-- ============================
                CARD: KUESIONER PER PERIODE
            =============================== --}}
            <div 
                id="kuesioner-section"
                x-show="showKuesionerSection"
                x-cloak
                class="max-w-full bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/70 mt-6"
                >
                {{-- HEADER --}}
                <div class="px-4 lg:px-5 py-3 border-b border-gray-100 dark:border-gray-700/70 
                            flex flex-col lg:flex-row lg:items-center lg:justify-between gap-2">

                    {{-- INFO PERIODE --}}
                    <div>
                        <p class="text-[11px] text-gray-500 dark:text-gray-400">
                            Periode:
                        </p>

                        <p class="mt-0.5 text-sm font-semibold text-gray-800 dark:text-gray-200">
                            <span x-text="selectedPeriodeName || '-'"></span>
                        </p>
                    </div>
                </div>

                {{-- TABLE WRAPPER --}}
                <div id="kuesioner-table-wrapper" class="w-full px-2 pb-2 lg:px-5 lg:pb-4">
                    @include('admin.kuesioner.partials.table', [
                        'pertanyaan'     => $pertanyaan ?? collect(),
                        'totalResponden' => $totalResponden ?? 0,
                    ])
                </div>
            </div>

            {{-- MODAL TAMBAH PERIODE & KUESIONER --}}
            <template x-teleport="body">
                <div
                    x-show="showCreate"
                    x-cloak
                    x-effect="document.body.classList.toggle('overflow-hidden', showCreate)"
                    class="fixed inset-0 z-40 flex items-center justify-center bg-black/40 backdrop-blur-sm"
                >
                    <div
                        class="w-full max-w-xl mx-4 bg-white dark:bg-gray-900 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 max-h-[85vh] overflow-y-auto"
                    >
                        <div class="px-4 sm:px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
                            <h3 class="text-sm sm:text-base font-semibold text-gray-900 dark:text-gray-100">
                                Tambah Periode & Kuesioner
                            </h3>
                            <button class="text-gray-400 hover:text-gray-600" @click="closeModals()">✕</button>
                        </div>

                        <form method="POST" action="{{ route('admin.periode.store') }}" class="px-4 sm:px-6 py-4 space-y-5">
                            @csrf

                            <input type="hidden" name="form_mode" value="create">
                            <input type="hidden" name="with_kuesioner" value="1">

                            {{-- BAGIAN 1: DATA PERIODE --}}
                            <div>
                                <p class="text-xs font-semibold text-gray-700 dark:text-gray-200 mb-2">
                                    Data Periode
                                </p>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-300 mb-1">
                                            Tahun Ajaran
                                        </label>
                                        <input
                                            type="text"
                                            name="tahun_ajaran"
                                            x-model="form.tahun_ajaran"
                                            @input="clearFieldError('tahun_ajaran')"
                                            placeholder="misal: 2024/2025"
                                            class="w-full rounded-lg border-gray-200 dark:border-gray-700 dark:bg-gray-900/70 text-xs sm:text-sm text-gray-600 dark:text-gray-300"
                                            required
                                        >
                                        <p
                                            x-show="errors.tahun_ajaran"
                                            x-text="errors.tahun_ajaran ? errors.tahun_ajaran[0] : ''"
                                            class="mt-1 text-[10px] text-red-500"
                                        ></p>
                                        <p
                                            x-show="errors.periode"
                                            x-text="errors.periode ? errors.periode[0] : ''"
                                            class="mt-1 text-[10px] text-red-500"
                                        ></p>
                                    </div>

                                    <div>
                                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-300 mb-1">
                                            Semester
                                        </label>
                                        <select name="semester" x-model="form.semester"
                                                class="w-full rounded-lg border-gray-200 dark:border-gray-700 dark:bg-gray-900/70 text-xs sm:text-sm text-gray-600 dark:text-gray-300"
                                                required>
                                            <option value="">- Pilih -</option>
                                            <option value="ganjil">Ganjil</option>
                                            <option value="genap">Genap</option>
                                        </select>
                                        <p
                                            x-show="errors.semester"
                                            x-text="errors.semester ? errors.semester[0] : ''"
                                            class="mt-1 text-[10px] text-red-500"
                                        ></p>
                                    </div>

                                    <div>
                                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-300 mb-1">
                                            Tanggal Mulai
                                        </label>
                                        <input type="date"
                                            name="tanggal_mulai"
                                            x-model="form.tanggal_mulai"
                                            @input="validateTanggal()"
                                            class="w-full rounded-lg border-gray-200 dark:border-gray-700 dark:bg-gray-900/70
                                                    text-xs sm:text-sm text-gray-600 dark:text-gray-300">
                                    </div>

                                    <div>
                                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-300 mb-1">
                                            Tanggal Selesai
                                        </label>
                                        <input type="date"
                                            name="tanggal_selesai"
                                            x-model="form.tanggal_selesai"
                                            @input="validateTanggal()"
                                            class="w-full rounded-lg border-gray-200 dark:border-gray-700 dark:bg-gray-900/70
                                                    text-xs sm:text-sm text-gray-600 dark:text-gray-300">
                                        <p x-show="errors.tanggal"
                                            class="text-[11px] text-red-500 mt-1"
                                            x-text="errors.tanggal">
                                        </p>
                                    </div>


                                    {{-- <div class="sm:col-span-2 mt-1">
                                        <label class="inline-flex items-center gap-2 text-[11px] text-gray-600 dark:text-gray-300 cursor-pointer">
                                            <input type="checkbox" name="is_aktif" value="1"
                                                x-model="form.is_aktif"
                                                class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                            <span>Jadikan periode ini sebagai periode aktif</span>
                                        </label>
                                    </div> --}}
                                </div>
                            </div>

                            <hr class="border-gray-100 dark:border-gray-800">

                            {{-- BAGIAN 2: PERTANYAAN KUESIONER --}}
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <p class="text-xs font-semibold text-gray-700 dark:text-gray-200">
                                        Pertanyaan Kuesioner
                                    </p>
                                    <p class="text-[11px] text-gray-500 dark:text-gray-400">
                                        Minimal <span class="font-semibold">5 pertanyaan</span>.
                                    </p>
                                </div>

                                <div class="space-y-2">
                                    <template x-for="(text, index) in pertanyaanList" :key="index">
                                        <div class="flex items-start gap-2">
                                            <div class="pt-2 w-5 text-[11px] text-gray-400" x-text="index + 1 + '.'"></div>

                                            <textarea
                                                class="flex-1 rounded-lg border-gray-200 dark:border-gray-700
                                                    dark:bg-gray-900/70 text-xs sm:text-sm text-gray-700 dark:text-gray-200"
                                                name="pertanyaan[]"
                                                rows="2"
                                                x-model="pertanyaanList[index]"
                                                placeholder="Tulis pertanyaan kuesioner..."
                                                required
                                            ></textarea>


                                            <div class="flex flex-col gap-1 pt-1">
                                                {{-- Tombol tambah baris (hanya di baris terakhir) --}}
                                                <button
                                                    type="button"
                                                    class="px-2 py-1 rounded-lg bg-gray-100 dark:bg-gray-800 text-[11px]"
                                                    @click="addPertanyaanRow()"
                                                    x-show="index === pertanyaanList.length - 1"
                                                >
                                                    +
                                                </button>

                                                {{-- Tombol hapus baris, minimal sisakan 5 --}}
                                                <button
                                                    type="button"
                                                    class="px-2 py-1 rounded-lg bg-red-100 dark:bg-red-900/40 text-[11px] text-red-600 dark:text-red-300"
                                                    @click="removePertanyaanRow(index)"
                                                    x-show="pertanyaanList.length > 5"
                                                >
                                                    x
                                                </button>
                                            </div>
                                        </div>
                                    </template>
                                </div>

                                {{-- Error global kalau kurang dari 5 --}}
                                <p
                                    x-show="errors.pertanyaan"
                                    x-text="errors.pertanyaan ? errors.pertanyaan[0] : ''"
                                    class="mt-1 text-[10px] text-red-500"
                                ></p>
                            </div>

                            <div class="mt-4 flex items-center justify-end gap-2">
                                <button type="button"
                                        @click="closeModals()"
                                        class="px-3 py-1.5 rounded-lg text-xs sm:text-sm border border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-300">
                                    Batal
                                </button>
                                <button type="submit"
                                        class="px-4 py-1.5 rounded-lg text-xs sm:text-sm font-semibold bg-indigo-600 text-white hover:bg-indigo-700">
                                    Simpan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </template>

            {{-- MODAL EDIT --}}
            <template x-teleport="body">
                <div
                    x-show="showEdit"
                    x-cloak
                    x-effect="document.body.classList.toggle('overflow-hidden', showEdit)"
                    class="fixed inset-0 z-40 flex items-center justify-center bg-black/40 backdrop-blur-sm"
                >
                    <div
                        class="w-full max-w-lg mx-4 bg-white dark:bg-gray-900 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 max-h-96 md:max-h-full overflow-scroll md:overflow-hidden"
                    >
                        <div class="px-4 sm:px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
                            <h3 class="text-sm sm:text-base font-semibold text-gray-900 dark:text-gray-100">
                                Edit Periode
                            </h3>
                            <button class="text-gray-400 hover:text-gray-600" @click="closeModals()">✕</button>
                        </div>

                        <form method="POST" x-bind:action="editAction" class="px-4 sm:px-6 py-4 space-y-3">
                            @csrf
                            @method('PUT')

                            <input type="hidden" name="form_mode" value="edit">
                            <input type="hidden" name="periode_id" x-model="form.id">

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-300 mb-1">
                                        Tahun Ajaran
                                    </label>
                                    <input
                                        type="text"
                                        name="tahun_ajaran"
                                        x-model="form.tahun_ajaran"
                                        @input="clearFieldError('tahun_ajaran')"
                                        class="w-full rounded-lg border-gray-200 dark:border-gray-700 dark:bg-gray-900/70 text-xs sm:text-sm text-gray-600 dark:text-gray-300"
                                        required
                                    >
                                    <p
                                        x-show="errors.tahun_ajaran"
                                        x-text="errors.tahun_ajaran ? errors.tahun_ajaran[0] : ''"
                                        class="mt-1 text-[10px] text-red-500"
                                    ></p>
                                    <p
                                        x-show="errors.periode"
                                        x-text="errors.periode ? errors.periode[0] : ''"
                                        class="mt-1 text-[10px] text-red-500"
                                    ></p>
                                </div>

                                <div>
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-300 mb-1">
                                        Semester
                                    </label>
                                    <select name="semester" x-model="form.semester"
                                            class="w-full rounded-lg border-gray-200 dark:border-gray-700 dark:bg-gray-900/70 text-xs sm:text-sm text-gray-600 dark:text-gray-300"
                                            required>
                                        <option value="">- Pilih -</option>
                                        <option value="ganjil">Ganjil</option>
                                        <option value="genap">Genap</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-300 mb-1">
                                        Tanggal Mulai
                                    </label>
                                    <input type="date" name="tanggal_mulai" x-model="form.tanggal_mulai"
                                           class="w-full rounded-lg border-gray-200 dark:border-gray-700 dark:bg-gray-900/70 text-xs sm:text-sm text-gray-600 dark:text-gray-300">
                                </div>

                                <div>
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-300 mb-1">
                                        Tanggal Selesai
                                    </label>
                                    <input type="date" name="tanggal_selesai" x-model="form.tanggal_selesai"
                                           class="w-full rounded-lg border-gray-200 dark:border-gray-700 dark:bg-gray-900/70 text-xs sm:text-sm text-gray-600 dark:text-gray-300">
                                </div>

                                {{-- <div class="sm:col-span-2 mt-1">
                                    <label class="inline-flex items-center gap-2 text-[11px] text-gray-600 dark:text-gray-300 cursor-pointer">
                                        <input type="checkbox" name="is_aktif" value="1"
                                            x-model="form.is_aktif"
                                            class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                        <span>Jadikan periode ini sebagai periode aktif</span>
                                    </label>
                                </div> --}}
                            </div>

                            <div class="mt-4 flex items-center justify-end gap-2">
                                <button type="button"
                                        @click="closeModals()"
                                        class="px-3 py-1.5 rounded-lg text-xs sm:text-sm border border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-300">
                                    Batal
                                </button>
                                <button type="submit"
                                        class="px-4 py-1.5 rounded-lg text-xs sm:text-sm font-semibold bg-indigo-600 text-white hover:bg-indigo-700">
                                    Update
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </template>

            {{-- MODAL HAPUS --}}
            <template x-teleport="body">
                <div
                    x-show="showDelete"
                    x-cloak
                    x-effect="document.body.classList.toggle('overflow-hidden', showDelete)"
                    class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm"
                >
                    <div
                        class="w-full max-w-sm mx-4 bg-white dark:bg-gray-900 rounded-2xl shadow-xl
                            border border-gray-200 dark:border-gray-700"
                    >
                        <div class="px-4 sm:px-5 pt-4 pb-3 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
                            <h3 class="text-sm sm:text-base font-semibold text-gray-900 dark:text-gray-100">
                                Konfirmasi Hapus
                            </h3>
                            <button class="text-gray-400 hover:text-gray-600" @click="closeModals()">✕</button>
                        </div>

                        <div class="px-4 sm:px-5 py-4 space-y-3">
                            <p class="text-sm text-gray-700 dark:text-gray-200">
                                Hapus periode:
                                <span class="font-semibold" x-text="deleteName"></span> ?
                            </p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                Tindakan ini tidak dapat dibatalkan.
                            </p>

                            <form method="POST" x-bind:action="deleteAction" class="mt-4 flex items-center justify-end gap-2">
                                @csrf
                                @method('DELETE')

                                <button
                                    type="button"
                                    @click="closeModals()"
                                    class="px-3 py-1.5 rounded-lg text-xs sm:text-sm border border-gray-200 dark:border-gray-700
                                        text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800"
                                >
                                    Batal
                                </button>

                                <button
                                    type="submit"
                                    class="px-4 py-1.5 rounded-lg text-xs sm:text-sm font-semibold
                                        bg-red-600 text-white hover:bg-red-700 shadow-sm"
                                >
                                    Ya, Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </template>

            {{-- MODAL NOTIFIKASI --}}
            <template x-teleport="body">
                <div
                    x-show="showAlert"
                    x-cloak
                    x-effect="document.body.classList.toggle('overflow-hidden', showAlert)"
                    class="fixed inset-0 z-50 flex items-center justify-center h-screen bg-black/40 backdrop-blur-sm"
                    x-transition.opacity
                >
                    <div
                        @click.stop
                        class="w-full max-w-lg mx-4 bg-white dark:bg-gray-900 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700"
                        x-transition.scale
                    >
                        <div class="px-4 sm:px-5 py-4 flex items-start gap-3">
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

                            <div class="flex-1">
                                <h3
                                    class="text-xs sm:text-sm font-semibold"
                                    :class="alertType === 'success'
                                        ? 'text-emerald-700 dark:text-emerald-300'
                                        : 'text-red-700 dark:text-red-300'"
                                >
                                    <span x-text="alertTitle"></span>
                                </h3>
                                <p class="mt-1 text-[11px] sm:text-xs text-gray-600 dark:text-gray-300" x-text="alertMessage"></p>
                            </div>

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

            {{-- MODAL FILTER --}}
            <template x-teleport="body">
                <div
                    x-show="showFilter"
                    x-cloak
                    class="fixed inset-0 z-40 flex items-center justify-center bg-black/40 backdrop-blur-sm"
                >
                    <div
                        @click.outside="showFilter = false"
                        class="w-full max-w-lg mx-4 bg-white dark:bg-gray-900 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700"
                    >
                        <div class="px-4 sm:px-5 py-3 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
                            <h3 class="text-sm sm:text-base font-semibold text-gray-900 dark:text-gray-100">
                                Filter Periode
                            </h3>
                            <button class="text-gray-400 hover:text-gray-600" @click="showFilter = false">✕</button>
                        </div>

                        <div class="px-4 sm:px-5 py-4 space-y-4 text-xs sm:text-sm">
                            <div class="space-y-1">
                                <label class="block font-medium text-gray-700 dark:text-gray-200">
                                    Semester
                                </label>
                                <select
                                    x-model="filters.semester"
                                    class="w-full rounded-lg border border-gray-200 dark:border-gray-700
                                        bg-gray-50 dark:bg-gray-900/70 text-gray-800 dark:text-gray-100
                                        text-xs sm:text-sm"
                                >
                                    <option value="">Semua</option>
                                    <option value="ganjil">Ganjil</option>
                                    <option value="genap">Genap</option>
                                </select>
                            </div>
                        </div>

                        <div class="px-4 sm:px-5 py-3 border-t border-gray-100 dark:border-gray-800 flex items-center justify-between">
                            <button
                                type="button"
                                @click="resetFilter(); liveSearch()"
                                class="px-3 py-1.5 rounded-lg text-xs sm:text-sm border border-gray-200 dark:border-gray-700
                                    text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800"
                            >
                                Reset
                            </button>
                            <button
                                type="button"
                                @click="applyFilter()"
                                class="px-4 py-1.5 rounded-lg text-xs sm:text-sm font-semibold
                                    bg-indigo-600 text-white hover:bg-indigo-700"
                            >
                                Terapkan
                            </button>
                        </div>
                    </div>
                </div>
            </template>

            {{-- MODAL KUESIONER --}}
            <template x-teleport="body">
                <div
                    x-show="showKuesionerModal"
                    x-cloak
                    class="fixed inset-0 z-40 flex items-center justify-center bg-black/40 backdrop-blur-sm"
                >
                    <div
                        class="w-full max-w-xl mx-4 bg-white dark:bg-gray-900 rounded-2xl shadow-xl
                            border border-gray-200 dark:border-gray-700 max-h-[80vh] overflow-y-auto"
                    >
                        <div
                            class="px-4 sm:px-6 py-4 border-b border-gray-100 dark:border-gray-800
                                flex items-center justify-between"
                        >
                            <div>
                                <h3 class="text-sm sm:text-base font-semibold text-gray-900 dark:text-gray-100">
                                    Manajemen Kuesioner
                                </h3>
                                <p class="text-[11px] text-gray-500 dark:text-gray-400 mt-0.5">
                                    Periode:
                                    <span class="font-semibold" x-text="kuesionerPeriodeName"></span>
                                </p>
                            </div>
                            <button class="text-gray-400 hover:text-gray-600" @click="showKuesionerModal = false">
                                ✕
                            </button>
                        </div>

                        <form
                            method="POST"
                            :action="`{{ url('admin/periode') }}/${kuesionerPeriodeId}/kuesioner-bulk`"
                            class="px-4 sm:px-6 py-4 space-y-3"
                        >
                            @csrf

                            <input type="hidden" name="periode_id" :value="kuesionerPeriodeId">
                            <input type="hidden" name="periode_nama" :value="kuesionerPeriodeName">
                            <input type="hidden" name="form_mode" value="kuesioner_bulk">

                            <p class="text-[11px] text-gray-500 dark:text-gray-400 mb-1">
                                Minimal <span class="font-semibold">5 pertanyaan</span>.
                                Kamu bisa menambah lebih banyak jika perlu.
                            </p>

                            <div class="space-y-2">
                                <template x-for="(text, index) in pertanyaanList" :key="index">
                                    <div class="flex items-start gap-2">
                                        <div
                                            class="pt-2 w-5 text-[11px] text-gray-400"
                                            x-text="index + 1 + '.'"
                                        ></div>

                                        <textarea
                                            class="flex-1 rounded-lg border-gray-200 dark:border-gray-700
                                                dark:bg-gray-900/70 text-xs sm:text-sm
                                                text-gray-700 dark:text-gray-200"
                                            name="pertanyaan[]"
                                            rows="2"
                                            x-model="pertanyaanList[index]"
                                            placeholder="Tulis pertanyaan kuesioner..."
                                        ></textarea>

                                        <div class="flex flex-col gap-1 pt-1">
                                            {{-- Tombol tambah baris (muncul di baris terakhir) --}}
                                            <button
                                                type="button"
                                                class="px-2 py-1 rounded-lg bg-gray-100 dark:bg-gray-800 text-[11px]"
                                                @click="addPertanyaanRow()"
                                                x-show="index === pertanyaanList.length - 1"
                                            >
                                                +
                                            </button>

                                            {{-- Tombol hapus baris, minimal sisakan 5 --}}
                                            <button
                                                type="button"
                                                class="px-2 py-1 rounded-lg bg-red-100 dark:bg-red-900/40
                                                    text-[11px] text-red-600 dark:text-red-300"
                                                @click="removePertanyaanRow(index)"
                                                x-show="pertanyaanList.length > 5"
                                            >
                                                x
                                            </button>
                                        </div>
                                    </div>
                                </template>
                            </div>

                            {{-- Error global kalau kurang dari 5 --}}
                            <p
                                x-show="errors.pertanyaan"
                                x-text="errors.pertanyaan ? errors.pertanyaan[0] : ''"
                                class="mt-1 text-[10px] text-red-500"
                            ></p>

                            <div class="mt-4 flex items-center justify-end gap-2">
                                <button
                                    type="button"
                                    @click="closeModals()"
                                    class="px-3 py-1.5 rounded-lg text-xs sm:text-sm
                                        border border-gray-200 dark:border-gray-700
                                        text-gray-600 dark:text-gray-300"
                                >
                                    Batal
                                </button>
                                <button
                                    type="submit"
                                    class="px-4 py-1.5 rounded-lg text-xs sm:text-sm font-semibold
                                        bg-indigo-600 text-white hover:bg-indigo-700"
                                >
                                    Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </template>


        </div>
    </div>

    @push('scripts')
    <script>
        function periodePage(flash = {}) {
            const hasSuccess = !!flash.success;
            const hasError   = !!flash.error;

            return {
                // ========= STATE DASAR =========
                showCreate: false,
                showEdit: false,
                showDelete: false,
                showFilter: false,
                showKuesionerModal: false,

                editAction: '',
                deleteAction: '',
                deleteName: '',

                form: {
                    id: null,
                    nama: '',  
                    tahun_ajaran: '',
                    semester: '',
                    tanggal_mulai: '',
                    tanggal_selesai: '',
                    is_aktif: false,
                },

                // list pertanyaan di modal create / tambah kuesioner
                pertanyaanList: Array.from({ length: 5 }, () => ''),

                // filter & search periode
                search: '',
                perPage: @js(request('per_page', 10)),
                filters: {
                    semester: '',
                },

                // ========= STATE KUESIONER PER PERIODE =========
                showKuesionerSection: false,

                selectedPeriodeId: null,
                selectedPeriodeName: '',
                selectedPeriodeTahun: '',
                selectedPeriodeSemester: '',

                kuesionerSearch: '',
                kuesionerPerPage: 10,

                totalResponden: 0,

                // modal “Tambah Kuesioner” (yang berdiri sendiri)
                kuesionerPeriodeId: null,
                kuesionerPeriodeName: '',

                // error & alert
                errors: {
                    ...(flash.serverErrors || {}),
                    tanggal: '',
                },
                showAlert: hasSuccess || hasError,
                alertType: hasError ? 'error' : 'success',
                alertTitle: hasError ? 'Gagal' : 'Berhasil',
                alertMessage: hasSuccess
                    ? flash.success
                    : (flash.error || 'Terjadi kesalahan. Silakan cek kembali data yang Anda masukkan.'),

                init() {
                    this.$watch('search', () => {
                        this.liveSearch();
                    });

                    this.$watch('kuesionerSearch', () => {
                        if (this.selectedPeriodeId) {
                            this.loadKuesioner();
                        }
                    });

                    if (flash.hasErrors && flash.oldForm) {
                        const mode      = flash.oldForm.form_mode || 'create';
                        const periodeId = flash.oldForm.periode_id || null;

                        // ==== ERROR DARI MODAL MANAJEMEN KUESIONER ====
                        if (mode === 'kuesioner_bulk') {
                            if (flash.oldForm.pertanyaan) {
                                this.pertanyaanList = Object.values(flash.oldForm.pertanyaan);
                            } else {
                                this.pertanyaanList = Array.from({ length: 5 }, () => '');
                            }

                            if (this.pertanyaanList.length < 5) {
                                const need = 5 - this.pertanyaanList.length;
                                this.pertanyaanList.push(...Array.from({ length: need }, () => ''));
                            }

                            this.kuesionerPeriodeId   = periodeId;
                            this.kuesionerPeriodeName = flash.oldForm.periode_nama || '';

                            this.showKuesionerModal = true;
                            this.showCreate         = false;
                            this.showEdit           = false;

                        // ==== ERROR DARI FORM CREATE / EDIT PERIODE ====
                        } else {
                            this.form.id               = periodeId;
                            this.form.tahun_ajaran     = flash.oldForm.tahun_ajaran ?? '';
                            this.form.semester         = flash.oldForm.semester ?? '';
                            this.form.tanggal_mulai    = flash.oldForm.tanggal_mulai ?? '';
                            this.form.tanggal_selesai  = flash.oldForm.tanggal_selesai ?? '';
                            this.form.is_aktif         = !!flash.oldForm.is_aktif;

                            if (flash.oldForm.pertanyaan) {
                                this.pertanyaanList = Object.values(flash.oldForm.pertanyaan);
                                if (this.pertanyaanList.length < 5) {
                                    const need = 5 - this.pertanyaanList.length;
                                    this.pertanyaanList.push(...Array.from({ length: need }, () => ''));
                                }
                            }

                            if (mode === 'edit') {
                                this.showEdit   = true;
                                this.showCreate = false;

                                if (periodeId) {
                                    this.editAction = '{{ url('admin/periode') }}' + '/' + periodeId;
                                }
                            } else {
                                this.showCreate = true;
                                this.showEdit   = false;
                            }
                        }

                        // >>> BAGIAN PENTING: apapun error-nya, kalau ada periode aktif,
                        // tetap tampilkan card kuesioner dengan data dari server.
                        if (flash.periodeAktif) {
                            this.selectedPeriodeId       = flash.periodeAktif.id;
                            this.selectedPeriodeName     = flash.periodeAktif.nama;
                            this.selectedPeriodeTahun    = flash.periodeAktif.tahun_ajaran || '';
                            this.selectedPeriodeSemester = flash.periodeAktif.semester || '';
                            this.showKuesionerSection    = true;
                        }

                    } else if (flash.periodeAktif) {
                        // kasus normal: tidak ada error, hanya set periode aktif saja
                        this.selectedPeriodeId       = flash.periodeAktif.id;
                        this.selectedPeriodeName     = flash.periodeAktif.nama;
                        this.selectedPeriodeTahun    = flash.periodeAktif.tahun_ajaran || '';
                        this.selectedPeriodeSemester = flash.periodeAktif.semester || '';
                        this.showKuesionerSection    = true;
                    }
                },




                resetForm() {
                    this.form = {
                        id: null,
                        tahun_ajaran: '',
                        semester: '',
                        tanggal_mulai: '',
                        tanggal_selesai: '',
                        is_aktif: false,
                    };
                    this.pertanyaanList = Array.from({ length: 5 }, () => '');
                    this.errors = {};
                },

                openCreate() {
                    this.resetForm();
                    this.showCreate = true;
                    this.showEdit   = false;
                    this.showDelete = false;
                },

                openEdit(row) {
    this.form.id           = row.id;
    this.form.tahun_ajaran = row.tahun_ajaran ?? '';
    this.form.semester     = row.semester ?? '';
    this.form.is_aktif     = !!row.is_aktif;

    // sudah dikirim dari Blade dalam format 'Y-m-d'
    this.form.tanggal_mulai   = row.tanggal_mulai ?? '';
    this.form.tanggal_selesai = row.tanggal_selesai ?? '';

    this.editAction = '{{ url('admin/periode') }}' + '/' + row.id;
    this.showEdit   = true;
    this.showCreate = false;
    this.showDelete = false;
},


                openDelete(url, name) {
                    this.deleteAction = url;
                    this.deleteName   = name ?? '';
                    this.showDelete   = true;
                    this.showCreate   = false;
                    this.showEdit     = false;
                },

                closeModals() {
                    this.showCreate = false;
                    this.showEdit   = false;
                    this.showDelete = false;
                    this.showFilter = false;
                    this.showKuesionerModal = false;
                    this.errors     = {};
                },

                clearFieldError(field) {
                    if (this.errors && this.errors[field]) {
                        delete this.errors[field];
                    }
                },

                // filter periode
                resetFilter() {
                    this.filters.semester = '';
                },

                applyFilter() {
                    this.showFilter = false;
                    this.liveSearch();
                },

                changePerPage() {
                    this.liveSearch(1);
                },

                liveSearch(page = null) {
                    const params = new URLSearchParams({
                        search: this.search || '',
                        semester: this.filters.semester || '',
                        per_page: this.perPage || 10,
                    });

                    if (page) {
                        params.append('page', page);
                    }

                    fetch("{{ route('admin.periode.search') }}?" + params.toString())
                        .then(res => res.text())
                        .then(html => {
                            document.getElementById('table-wrapper').innerHTML = html;
                        });
                },

                hasActiveFilter() {
                    return !!this.filters.semester;
                },

                clearFilter(field) {
                    if (field === 'semester') {
                        this.filters.semester = '';
                    }
                    this.liveSearch();
                },

                // pertanyaan di modal create periode
                addPertanyaanRow() {
                    this.pertanyaanList.push('');
                },

                removePertanyaanRow(index) {
                    if (this.pertanyaanList.length <= 5) return;
                    this.pertanyaanList.splice(index, 1);
                },

                // ========= KUESIONER PER PERIODE =========
                selectPeriode(periode) {
                    // periode dikirim dari Blade: {id, nama, tahun_ajaran, semester}
                    this.selectedPeriodeId       = periode.id;
                    this.selectedPeriodeName     = periode.nama;
                    this.selectedPeriodeTahun    = periode.tahun_ajaran || '';
                    this.selectedPeriodeSemester = periode.semester || '';

                    this.showKuesionerSection = true;

                    this.loadKuesioner();
                    this.loadTotalResponden();

                    setTimeout(() => {
                        const el = document.getElementById('kuesioner-section');
                        if (el) {
                            el.scrollIntoView({ behavior: 'smooth' });
                        }
                    }, 150);
                },

                loadKuesioner(page = 1, options = {}) {
                    if (!this.selectedPeriodeId) return;

                    const { silent = false } = options;

                    const params = new URLSearchParams({
                        search: this.kuesionerSearch || '',
                        per_page: this.kuesionerPerPage || 10,
                        page
                    });

                    const url  = `/admin/periode/${this.selectedPeriodeId}/kuesioner?` + params.toString();
                    const wrap = document.getElementById('kuesioner-table-wrapper');

                    fetch(url)
                        .then(res => {
                            if (!res.ok) throw new Error("HTTP " + res.status);
                            return res.text();                    // ← PENTING!
                        })
                        .then(html => {
                            if (wrap) wrap.innerHTML = html;      // ← tempel partial HTML
                        })
                        .catch(err => {
                            console.error('Gagal memuat kuesioner:', err);

                            // Jangan kosongkan tabel
                            if (!silent) {
                                this.showAlert    = true;
                                this.alertType    = 'error';
                                this.alertTitle   = 'Gagal';
                                this.alertMessage = 'Gagal memuat data kuesioner.';
                            }
                        });
                },



                loadTotalResponden() {
                    if (!this.selectedPeriodeId) return;

                    fetch(`/admin/periode/${this.selectedPeriodeId}/responden-total`)
                        .then(res => res.json())
                        .then(data => {
                            this.totalResponden = data.total ?? 0;
                        })
                        .catch(() => {
                            this.totalResponden = 0;
                        });
                },

                // modal tambah kuesioner manual (kalau masih dipakai)
                openKuesionerModal(periode) {
                    this.kuesionerPeriodeId   = periode.id;
                    this.kuesionerPeriodeName = periode.nama || '';
                    this.pertanyaanList       = Array.from({ length: 5 }, () => '');
                    this.showKuesionerModal   = true;
                },

                openManageKuesioner(periode = null) {
                    // kalau periode dikirim dari Blade (via @click)
                    if (periode && periode.id) {
                        this.kuesionerPeriodeId   = periode.id;
                        this.kuesionerPeriodeName = periode.nama || '';

                        // kalau ada daftar pertanyaan dari Blade → isi ke pertanyaanList
                        if (Array.isArray(periode.pertanyaan) && periode.pertanyaan.length) {
                            this.pertanyaanList = Array.from(periode.pertanyaan);
                        } else {
                            this.pertanyaanList = Array.from({ length: 5 }, () => '');
                        }
                    } else if (this.selectedPeriodeId) {
                        // fallback kalau dipanggil tanpa payload, pakai periode terpilih
                        this.kuesionerPeriodeId   = this.selectedPeriodeId;
                        this.kuesionerPeriodeName = this.selectedPeriodeName || '';
                    }

                    // pastikan minimal selalu punya 5 baris
                    if (this.pertanyaanList.length < 5) {
                        const need = 5 - this.pertanyaanList.length;
                        this.pertanyaanList.push(...Array.from({ length: need }, () => ''));
                    }

                    this.showKuesionerModal = true;
                },

                validateTanggal() {
                    if (this.form.tanggal_mulai && this.form.tanggal_selesai) {
                        if (this.form.tanggal_selesai < this.form.tanggal_mulai) {
                            this.errors.tanggal = "Tanggal selesai tidak boleh lebih awal dari tanggal mulai.";
                        } else {
                            this.errors.tanggal = "";
                        }
                    }
                }
            }
        }
    </script>
    @endpush
</x-app-layout>