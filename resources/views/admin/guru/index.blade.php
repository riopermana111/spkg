<x-app-layout title="Manajemen Guru">
    <div class="py-20 lg:py-10">
        <div 
            x-data="guruPage({
                success: @js(session('success')),
                error: @js(session('error')),
                hasErrors: @js($errors->any()),
                serverErrors:@js($errors->toArray()),
                oldForm:   @js(old()),
            })"
            x-init="init()"
            class="card-container 2xl:w-full mx-auto px-3 lg:px-8 space-y-6"
        >

            {{-- Header halaman --}}
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
                <div>
                    <h1 class="text-lg lg:text-xl font-semibold text-gray-900 dark:text-gray-100">
                        Manajemen Guru
                    </h1>
                    <p class="mt-1 text-xs lg:text-sm text-gray-500 dark:text-gray-400">
                        Kelola data akun dan profil guru yang terdaftar di sistem.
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

                    {{-- Tambah Guru (buka modal) --}}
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
                        Tambah Data Guru
                    </button>
                </div>
            </div>

            {{-- Card utama --}}
            <div class="max-w-full bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700/70">
                <div class="px-4 lg:px-5 py-3 border-b border-gray-100 dark:border-gray-700/70">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
                        {{-- Kiri: judul --}}
                        <div>
                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">
                                Data Guru
                            </p>
                            <p class="text-[11px] lg:text-xs text-gray-400 dark:text-gray-500">
                                Daftar guru yang sudah memiliki akun di sistem.
                            </p>
                        </div>

                        {{-- Kanan: chip filter + search --}}
                        <div class="w-full lg:w-auto">
                            <div class="flex flex-col lg:flex-row items-stretch lg:items-end gap-2">
                                {{-- Chip filter aktif --}}
                                <div
                                    x-show="hasActiveFilter()"
                                    x-cloak
                                    class="flex flex-wrap justify-start lg:justify-end gap-1.5 text-[11px]"
                                >
                                    {{-- Jenis kelamin --}}
                                    <template x-if="filters.jenis_kelamin">
                                        <div class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full
                                                    bg-indigo-50 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-200
                                                    border border-indigo-100 dark:border-indigo-800">
                                            <span class="font-medium"
                                                x-text="filters.jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan'">
                                            </span>
                                            <button type="button"
                                                    @click="clearFilter('jenis_kelamin')"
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
                                        placeholder="Cari nama / NIP / Mapel / Kelas"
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
                <div id="table-wrapper" class="w-auto px-2 pb-2 lg:px-5 lg:pb-4">
                    @include('admin.guru.partials.table', ['guru' => $guru])
                </div>
            </div>

            {{-- MODAL TAMBAH GURU --}}
            <template x-teleport="body">
                <div
                    x-show="showCreate"
                    x-cloak
                    x-effect="document.body.classList.toggle('overflow-hidden', showCreate)"
                    class="fixed inset-0 z-40 flex items-center justify-center bg-black/40 backdrop-blur-sm"
                >
                    <div
                        class="w-full max-w-lg mx-4 bg-white dark:bg-gray-900 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 max-h-96 md:max-h-full overflow-scroll md:overflow-hidden"
                    >
                        <div class="px-4 sm:px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
                            <h3 class="text-sm sm:text-base font-semibold text-gray-900 dark:text-gray-100">
                                Tambah Data Guru
                            </h3>
                            <button class="text-gray-400 hover:text-gray-600" @click="closeModals()">✕</button>
                        </div>

                        <form method="POST" action="{{ route('admin.guru.store') }}" class="px-4 sm:px-6 py-4 space-y-3">
                            @csrf

                            <input type="hidden" name="form_mode" value="create">

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-300 mb-1">
                                        NIP
                                    </label>
                                    <input
                                        type="text"
                                        name="nip"
                                        x-model="form.nip"
                                        @input="clearFieldError('nip')"
                                        class="w-full rounded-lg border-gray-200 dark:border-gray-700 dark:bg-gray-900/70 text-xs sm:text-sm text-gray-600 dark:text-gray-300"
                                        required
                                    >
                                    <p
                                        x-show="errors.nip"
                                        x-text="errors.nip ? errors.nip[0] : ''"
                                        class="mt-1 text-[10px] text-red-500"
                                    ></p>
                                </div>

                                <div>
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-300 mb-1">
                                        Nama Lengkap
                                    </label>
                                    <input type="text" name="nama_lengkap" x-model="form.nama_lengkap"
                                           class="w-full rounded-lg border-gray-200 dark:border-gray-700 dark:bg-gray-900/70 text-xs sm:text-sm text-gray-600 dark:text-gray-300"
                                           required>
                                </div>

                                <div>
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-300 mb-1">
                                        Tanggal Lahir
                                    </label>
                                    <input type="date" name="tanggal_lahir" x-model="form.tanggal_lahir"
                                           class="w-full rounded-lg border-gray-200 dark:border-gray-700 dark:bg-gray-900/70 text-xs sm:text-sm text-gray-600 dark:text-gray-300"
                                           required>
                                    <p class="mt-1 text-[10px] text-gray-400">
                                        Password default: tanggal lahir (format ddmmyy), contoh 09-03-1985 → <span class="font-mono">090385</span>.
                                    </p>
                                </div>

                                <div>
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-300 mb-1">
                                        Jenis Kelamin
                                    </label>
                                    <select name="jenis_kelamin" x-model="form.jenis_kelamin"
                                            class="w-full rounded-lg border-gray-200 dark:border-gray-700 dark:bg-gray-900/70 text-xs sm:text-sm text-gray-600 dark:text-gray-300"
                                            required>
                                        <option value="">- Pilih -</option>
                                        <option value="L">Laki-laki</option>
                                        <option value="P">Perempuan</option>
                                    </select>
                                </div>

                                {{-- Pengampu Mata Pelajaran (bisa lebih dari 1) --}}
                                <div class="sm:col-span-2">
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-300 mb-1">
                                        Mata Pelajaran yang Diampu
                                    </label>

                                    <template x-for="(mapel, index) in form.pengampu_mata_pelajaran" :key="index">
                                        <div class="flex items-center gap-2 mb-2">
                                            <input
                                                type="text"
                                                :name="`pengampu_mata_pelajaran[${index}]`"
                                                x-model="form.pengampu_mata_pelajaran[index]"
                                                class="w-full rounded-lg border-gray-200 dark:border-gray-700 dark:bg-gray-900/70 text-xs sm:text-sm text-gray-600 dark:text-gray-300"
                                                placeholder="misal: Matematika"
                                                required
                                            >
                                            <button
                                                type="button"
                                                class="px-2 py-1 rounded-lg bg-gray-100 dark:bg-gray-800 text-xs"
                                                @click="addMapelField()"
                                            >
                                                +
                                            </button>
                                            <button
                                                type="button"
                                                class="px-2 py-1 rounded-lg bg-red-100 dark:bg-red-900/40 text-xs text-red-600 dark:text-red-300"
                                                @click="removeMapelField(index)"
                                                x-show="form.pengampu_mata_pelajaran.length > 1"
                                            >
                                                x
                                            </button>
                                        </div>
                                    </template>

                                    <p
                                        x-show="errors.pengampu_mata_pelajaran"
                                        x-text="errors.pengampu_mata_pelajaran ? errors.pengampu_mata_pelajaran[0] : ''"
                                        class="mt-1 text-[10px] text-red-500"
                                    ></p>
                                </div>

                                <div>
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-300 mb-1">
                                        Kelas yang diajar
                                    </label>
                                    <input
                                        type="text"
                                        name="kelas_yang_diampu"
                                        x-model="form.kelas_yang_diampu"
                                        placeholder="misal: VII A, VII B, VII C, VII 1, VII 2...."
                                        class="w-full rounded-lg border-gray-200 dark:border-gray-700 dark:bg-gray-900/70
                                            text-xs sm:text-sm text-gray-600 dark:text-gray-300"
                                        required
                                    />

                                    <p class="mt-1 text-[10px] text-gray-400">
                                        Pisahkan dengan koma jika lebih dari satu kelas.
                                    </p>
                                    {{-- @error('kelas_yang_diampu')
                                        <p class="mt-1 text-[10px] text-red-500">{{ $message }}</p>
                                    @enderror --}}
                                </div>


                                <div>
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-300 mb-1">
                                        No. HP (Opsional)
                                    </label>
                                    <input type="text" name="no_hp" x-model="form.no_hp"
                                           class="w-full rounded-lg border-gray-200 dark:border-gray-700 dark:bg-gray-900/70 text-xs sm:text-sm text-gray-600 dark:text-gray-300">
                                </div>

                                {{-- <div class="sm:col-span-2">
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-300 mb-1">
                                        Alamat (Opsional)
                                    </label>
                                    <textarea name="alamat" x-model="form.alamat" rows="2"
                                              class="w-full rounded-lg border-gray-200 dark:border-gray-700 dark:bg-gray-900/70 text-xs sm:text-sm text-gray-600 dark:text-gray-300"></textarea>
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
                                    Simpan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </template>

            {{-- MODAL EDIT GURU --}}
            <template x-teleport="body">
                <div
                    x-show="showEdit"
                    x-cloak
                    x-effect="document.body.classList.toggle('overflow-hidden', showEdit)"
                    class="fixed inset-0 z-40 flex items-center justify-center bg-black/40 backdrop-blur-sm "
                >
                    <div
                        class="w-full max-w-lg mx-4 bg-white dark:bg-gray-900 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 max-h-96  overflow-y-scroll  md:max-h-[80vh]"
                    >
                        <div class="px-4 sm:px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
                            <h3 class="text-sm sm:text-base font-semibold text-gray-900 dark:text-gray-100">
                                Edit Data Guru
                            </h3>
                            <button class="text-gray-400 hover:text-gray-600" @click="closeModals()">✕</button>
                        </div>

                        <form method="POST" x-bind:action="editAction" class="px-4 sm:px-6 py-4 space-y-3">
                            @csrf
                            @method('PUT')

                            <input type="hidden" name="form_mode" value="edit">
                            <input type="hidden" name="guru_id" x-model="form.id">

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-300 mb-1">
                                        NIP
                                    </label>
                                    <input
                                        type="text"
                                        name="nip"
                                        x-model="form.nip"
                                        @input="clearFieldError('nip')"
                                        class="w-full rounded-lg border-gray-200 dark:border-gray-700 dark:bg-gray-900/70 text-xs sm:text-sm text-gray-600 dark:text-gray-300"
                                        required
                                    >
                                    <p
                                        x-show="errors.nip"
                                        x-text="errors.nip ? errors.nip[0] : ''"
                                        class="mt-1 text-[10px] text-red-500"
                                    ></p>
                                </div>

                                <div>
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-300 mb-1">
                                        Nama Lengkap
                                    </label>
                                    <input type="text" name="nama_lengkap" x-model="form.nama_lengkap"
                                           class="w-full rounded-lg border-gray-200 dark:border-gray-700 dark:bg-gray-900/70 text-xs sm:text-sm text-gray-600 dark:text-gray-300"
                                           required>
                                </div>

                                <div>
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-300 mb-1">
                                        Tanggal Lahir
                                    </label>
                                    <input type="date" name="tanggal_lahir" x-model="form.tanggal_lahir"
                                           class="w-full rounded-lg border-gray-200 dark:border-gray-700 dark:bg-gray-900/70 text-xs sm:text-sm text-gray-600 dark:text-gray-300">
                                </div>

                                <div>
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-300 mb-1">
                                        Jenis Kelamin
                                    </label>
                                    <select name="jenis_kelamin" x-model="form.jenis_kelamin"
                                            class="w-full rounded-lg border-gray-200 dark:border-gray-700 dark:bg-gray-900/70 text-xs sm:text-sm text-gray-600 dark:text-gray-300" required>
                                        <option value="">- Pilih -</option>
                                        <option value="L">Laki-laki</option>
                                        <option value="P">Perempuan</option>
                                    </select>
                                </div>

                                {{-- Pengampu Mata Pelajaran --}}
                                <div class="sm:col-span-2">
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-300 mb-1">
                                        Mata Pelajaran yang Diampu
                                    </label>

                                    <template x-for="(mapel, index) in form.pengampu_mata_pelajaran" :key="index">
                                        <div class="flex items-center gap-2 mb-2">
                                            <input
                                                type="text"
                                                :name="`pengampu_mata_pelajaran[${index}]`"
                                                x-model="form.pengampu_mata_pelajaran[index]"
                                                class="w-full rounded-lg border-gray-200 dark:border-gray-700 dark:bg-gray-900/70 text-xs sm:text-sm text-gray-600 dark:text-gray-300"
                                                required
                                            >
                                            <button
                                                type="button"
                                                class="px-2 py-1 rounded-lg bg-gray-100 dark:bg-gray-800 text-xs"
                                                @click="addMapelField()"
                                            >
                                                +
                                            </button>
                                            <button
                                                type="button"
                                                class="px-2 py-1 rounded-lg bg-red-100 dark:bg-red-900/40 text-xs text-red-600 dark:text-red-300"
                                                @click="removeMapelField(index)"
                                                x-show="form.pengampu_mata_pelajaran.length > 1"
                                            >
                                                x
                                            </button>
                                        </div>
                                    </template>
                                </div>

                                <div>
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-300 mb-1">
                                        Kelas yang diajar
                                    </label>
                                    <input
                                        type="text"
                                        name="kelas_yang_diampu"
                                        x-model="form.kelas_yang_diampu"
                                        placeholder="misal: VII A, VII B, VII C, VII 1, VII 2...."
                                        class="w-full rounded-lg border-gray-200 dark:border-gray-700 dark:bg-gray-900/70
                                            text-xs sm:text-sm text-gray-600 dark:text-gray-300"
                                        required
                                    />

                                    <p class="mt-1 text-[10px] text-gray-400">
                                        Pisahkan dengan koma jika lebih dari satu kelas.
                                    </p>
                                    @error('kelas_yang_diampu')
                                        <p class="mt-1 text-[10px] text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-300 mb-1">
                                        No. HP
                                    </label>
                                    <input type="text" name="no_hp" x-model="form.no_hp"
                                           class="w-full rounded-lg border-gray-200 dark:border-gray-700 dark:bg-gray-900/70 text-xs sm:text-sm text-gray-600 dark:text-gray-300">
                                </div>

                                {{-- <div class="sm:col-span-2">
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-300 mb-1">
                                        Alamat
                                    </label>
                                    <textarea name="alamat" x-model="form.alamat" rows="2"
                                              class="w-full rounded-lg border-gray-200 dark:border-gray-700 dark:bg-gray-900/70 text-xs sm:text-sm text-gray-600 dark:text-gray-300"></textarea>
                                </div> --}}

                                <p class="mt-1 text-[10px] text-gray-400">
                                    Password default menggunakan tanggal lahir (format <span class="font-mono">ddmmyy</span>),
                                    contoh 09-03-1985 → <span class="font-mono">090385</span>.
                                </p>

                                <label class="mt-2 inline-flex items-center gap-2 text-[11px] text-gray-600 dark:text-gray-300 cursor-pointer">
                                    <input type="checkbox" name="reset_password" value="1"
                                        class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                    <span>Reset password ke default (sesuai tanggal lahir)</span>
                                </label>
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

            {{-- MODAL HAPUS GURU --}}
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
                            <div class="flex items-start gap-3">
                                <div class="mt-0.5 flex w-14 h-8 items-center justify-center rounded-full
                                            bg-red-100 text-red-600 dark:bg-red-900/40 dark:text-red-300">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none">
                                        <path d="M12 9v4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                        <circle cx="12" cy="16" r="0.75" fill="currentColor"/>
                                        <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2"/>
                                    </svg>
                                </div>
                                <div class="space-y-1">
                                    <p class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                        Hapus data guru?
                                    </p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                        Data akun dan profil guru akan dihapus dari sistem.
                                        Tindakan ini tidak dapat dibatalkan.
                                    </p>
                                    <p class="text-xs text-gray-700 dark:text-gray-200">
                                        Guru:
                                        <span class="font-semibold" x-text="deleteName"></span>
                                    </p>
                                </div>
                            </div>

                            <form method="POST" x-bind:action="deleteAction" class="mt-4 flex items-center justify-end gap-2">
                                @csrf
                                @method('DELETE')

                                <button
                                    type="button"
                                    @click="closeModals()
                                    "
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
                    class="fixed inset-0 z-50 flex items-center justify-center h-screen bg-black/40 backdrop-blur-sm"
                    x-effect="document.body.classList.toggle('overflow-hidden', showAlert)"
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
                    x-effect="document.body.classList.toggle('overflow-hidden', showFilter)"
                    class="fixed inset-0 z-40 flex items-center justify-center bg-black/40 backdrop-blur-sm"
                >
                    <div
                        @click.outside="showFilter = false"
                        class="w-full max-w-lg mx-4 bg-white dark:bg-gray-900 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700"
                    >
                        <div class="px-4 sm:px-5 py-3 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
                            <h3 class="text-sm sm:text-base font-semibold text-gray-900 dark:text-gray-100">
                                Filter Guru
                            </h3>
                            <button class="text-gray-400 hover:text-gray-600" @click="showFilter = false">✕</button>
                        </div>

                        <div class="px-4 sm:px-5 py-4 space-y-4 text-xs sm:text-sm">
                            {{-- Jenis Kelamin --}}
                            <div class="space-y-1">
                                <label class="block font-medium text-gray-700 dark:text-gray-200">
                                    Jenis Kelamin
                                </label>
                                <select
                                    x-model="filters.jenis_kelamin"
                                    class="w-full rounded-lg border border-gray-200 dark:border-gray-700
                                        bg-gray-50 dark:bg-gray-900/70 text-gray-800 dark:text-gray-100
                                        text-xs sm:text-sm"
                                >
                                    <option value="">Semua</option>
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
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

        </div>
    </div>

    @push('scripts')
    <script>
        function guruPage(flash = {}) {
            const hasSuccess = !!flash.success;
            const hasError   = !!flash.error;

            return {
                // modal
                showCreate: false,
                showEdit: false,
                showDelete: false,
                showFilter: false,

                editAction: '',
                deleteAction: '',
                deleteName: '',

                errors: {},

                // data form
                form: {
                    id: null,
                    nip: '',
                    nama_lengkap: '',
                    tanggal_lahir: '',
                    alamat: '',
                    jenis_kelamin: '',
                    no_hp: '',
                    pengampu_mata_pelajaran: [''],
                    kelas_yang_diampu: '',
                },

                // filter + search
                search: '',
                perPage: @js(request('per_page', 10)),
                filters: {
                    jenis_kelamin: '',
                },

                // notif
                showAlert: hasSuccess || hasError,
                alertType: hasError ? 'error' : 'success',
                alertTitle: hasError ? 'Gagal menyimpan data' : 'Berhasil',
                alertMessage: hasSuccess
                    ? flash.success
                    : (flash.error || 'Terjadi kesalahan. Silakan cek kembali data yang Anda masukkan.'),

                init() {
                    this.$watch('search', () => {
                        this.liveSearch();
                    });

                    this.errors = flash.serverErrors || {};

                    if (flash.hasErrors && flash.oldForm) {
                        const mode   = flash.oldForm.form_mode || 'create';
                        const guruId = flash.oldForm.guru_id || null;

                        this.form.id            = guruId;
                        this.form.nip           = flash.oldForm.nip ?? '';
                        this.form.nama_lengkap  = flash.oldForm.nama_lengkap ?? '';
                        this.form.tanggal_lahir = flash.oldForm.tanggal_lahir ?? '';
                        this.form.alamat        = flash.oldForm.alamat ?? '';
                        this.form.jenis_kelamin = flash.oldForm.jenis_kelamin ?? '';
                        this.form.no_hp         = flash.oldForm.no_hp ?? '';
                        this.form.kelas_yang_diampu  = flash.oldForm.kelas_yang_diampu ?? '';

                        // kalau oldForm mapel dikirim sebagai array
                        if (flash.oldForm.pengampu_mata_pelajaran) {
                            this.form.pengampu_mata_pelajaran = Object.values(flash.oldForm.pengampu_mata_pelajaran);
                        }

                        if (mode === 'edit') {
                            this.showEdit   = true;
                            this.showCreate = false;

                            if (guruId) {
                                this.editAction = '{{ url('admin/guru') }}' + '/' + guruId;
                            }
                        } else {
                            this.showCreate = true;
                            this.showEdit   = false;
                        }
                    }
                },

                resetForm() {
                    this.form = {
                        id: null,
                        nip: '',
                        nama_lengkap: '',
                        tanggal_lahir: '',
                        alamat: '',
                        jenis_kelamin: '',
                        no_hp: '',
                        kelas_yang_diampu: '',
                        pengampu_mata_pelajaran: [''],
                    };
                    this.errors = {};
                },

                addMapelField() {
                    this.form.pengampu_mata_pelajaran.push('');
                },

                removeMapelField(index) {
                    if (this.form.pengampu_mata_pelajaran.length > 1) {
                        this.form.pengampu_mata_pelajaran.splice(index, 1);
                    }
                },

                openCreate() {
                    this.resetForm();
                    this.showCreate = true;
                    this.showEdit   = false;
                    this.showDelete = false;
                },

                openEdit(row) {
                    this.form.id           = row.id;
                    this.form.nip          = row.nip ?? '';
                    this.form.nama_lengkap = row.nama_lengkap ?? '';

                    // sudah Y-m-d dari Blade
                    this.form.tanggal_lahir = row.tanggal_lahir ?? '';

                    this.form.alamat        = row.alamat ?? '';
                    this.form.jenis_kelamin = row.jenis_kelamin ?? '';
                    this.form.no_hp         = row.no_hp ?? '';

                    this.form.pengampu_mata_pelajaran =
                        Array.isArray(row.pengampu_mata_pelajaran) && row.pengampu_mata_pelajaran.length
                            ? row.pengampu_mata_pelajaran
                            : [''];

                    this.form.kelas_yang_diampu = Array.isArray(row.kelas_yang_diampu)
                        ? row.kelas_yang_diampu.join(', ')
                        : (row.kelas_yang_diampu ?? '');

                    this.editAction = '{{ url('admin/guru') }}' + '/' + row.id;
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
                    this.errors     = {};
                },

                clearFieldError(field) {
                    if (this.errors && this.errors[field]) {
                        delete this.errors[field];
                    }
                },

                // FILTER
                resetFilter() {
                    this.filters.jenis_kelamin = '';
                },

                applyFilter() {
                    this.showFilter = false;
                    this.liveSearch();
                },

                changePerPage() {
                    this.liveSearch(1);
                },

                // LIVE SEARCH
                liveSearch(page = null) {
                    const params = new URLSearchParams({
                        search: this.search || '',
                        jenis_kelamin: this.filters.jenis_kelamin || '',
                        per_page: this.perPage || 10,
                    });

                    if (page) {
                        params.append('page', page);
                    }

                    fetch("{{ route('admin.guru.search') }}?" + params.toString())
                        .then(res => res.text())
                        .then(html => {
                            document.getElementById('table-wrapper').innerHTML = html;
                        });
                },

                hasActiveFilter() {
                    return !!this.filters.jenis_kelamin;
                },

                clearFilter(field) {
                    if (field === 'jenis_kelamin') {
                        this.filters.jenis_kelamin = '';
                    }
                    this.liveSearch();
                },
            }
        }
    </script>
    @endpush
</x-app-layout>
