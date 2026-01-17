<x-app-layout title="Manajemen Siswa">
    <div class="py-20 lg:py-10">
        <div 
            x-data="siswaPage({
                success: @js(session('success')),
                error: @js(session('error')),
                hasErrors: @js($errors->any()),
                serverErrors:@js($errors->toArray()),
                oldForm:   @js(old()),
            })"
             x-init="init()"
            class="
            card-container
                xl:w-full    {{-- desktop lebar --}}
                mx-auto
                px-3 lg:px-8
                space-y-6"
            >

            {{-- Header halaman --}}
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
                <div>
                    <h1 class="text-lg lg:text-xl font-semibold text-gray-900 dark:text-gray-100">
                        Manajemen Siswa
                    </h1>
                    <p class="mt-1 text-xs lg:text-sm text-gray-500 dark:text-gray-400">
                        Kelola data akun dan profil siswa yang terdaftar di sistem.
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


                    {{-- Tambah Siswa (buka modal) --}}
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
                        Tambah Data Siswa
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
                                Data Siswa
                            </p>
                            <p class="text-[11px] lg:text-xs text-gray-400 dark:text-gray-500">
                                Daftar siswa yang sudah memiliki akun di sistem.
                            </p>
                        </div>

                        {{-- Kanan: search + chip filter --}}
                        <div class="w-full lg:w-auto">
                            <div class="flex flex-col lg:flex-row items-stretch lg:items-end gap-2"> 
                                {{-- Chip filter aktif --}}
                                <div
                                    x-show="hasActiveFilter()"
                                    x-cloak
                                    class="flex flex-wrap justify-start lg:justify-end gap-1.5 text-[11px]"
                                    >
                                    {{-- Tingkat --}}
                                    <template x-if="filters.tingkat">
                                        <div class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full
                                                    bg-indigo-50 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-200
                                                    border border-indigo-100 dark:border-indigo-800">
                                            <span class="font-medium" x-text="`Tingkat: ${filters.tingkat}`"></span>
                                            <button type="button"
                                                    @click="clearFilter('tingkat')"
                                                    class="ml-0.5 leading-none text-[10px] hover:text-indigo-900 dark:hover:text-white">
                                                ✕
                                            </button>
                                        </div>
                                    </template>

                                    {{-- Sub kelas --}}
                                    <template x-if="filters.sub_kelas">
                                        <div class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full
                                                    bg-indigo-50 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-200
                                                    border border-indigo-100 dark:border-indigo-800">
                                            <span class="font-medium" x-text="`Nomor Kelas: ${filters.sub_kelas}`"></span>
                                            <button type="button"
                                                    @click="clearFilter('sub_kelas')"
                                                    class="ml-0.5 leading-none text-[10px] hover:text-indigo-900 dark:hover:text-white">
                                                ✕
                                            </button>
                                        </div>
                                    </template>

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
                                        placeholder="Cari nama / NISN"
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



                {{-- Tabel + pagination (dibungkus, biar gampang diganti via JS) --}}
                <div id="table-wrapper" class="w-full px-2 pb-2 lg:px-5 lg:pb-4">
                    @include('admin.siswa.partials.table', ['siswa' => $siswa])
                </div>
            </div>

            {{-- MODAL TAMBAH SISWA --}}
            <template x-teleport="body">
                <div
                    x-show="showCreate"
                    x-cloak
                    x-effect="document.body.classList.toggle('overflow-hidden', showCreate)"
                    class="fixed inset-0 z-40 flex items-center justify-center bg-black/40 backdrop-blur-sm"
                    >
                    <div
                        {{-- @click.outside="closeModals()" --}}
                        class="w-full max-w-lg mx-4 bg-white dark:bg-gray-900 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 max-h-96 md:max-h-full overflow-scroll md:overflow-hidden"
                    >
                        <div class="px-4 sm:px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
                            <h3 class="text-sm sm:text-base font-semibold text-gray-900 dark:text-gray-100">
                                Tambah Data Siswa
                            </h3>
                            <button class="text-gray-400 hover:text-gray-600" @click="closeModals()">✕</button>
                        </div>
    
                        <form method="POST" action="{{ route('admin.siswa.store') }}" class="px-4 sm:px-6 py-4 space-y-3">
                            @csrf
                            
                            <input type="hidden" name="form_mode" value="create">

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-300 mb-1">
                                        NISN
                                    </label>
                                    <input
                                        type="text"
                                        name="nis"
                                        x-model="form.nis"
                                        @input="clearFieldError('nis')"   {{-- ⬅️ hapus error saat user mengubah isi --}}
                                        class="w-full rounded-lg border-gray-200 dark:border-gray-700 dark:bg-gray-900/70 text-xs sm:text-sm text-gray-600 dark:text-gray-300"
                                        required
                                    >

                                    {{-- tampilkan error NIS kalau ada --}}
                                    <p
                                        x-show="errors.nis"
                                        x-text="errors.nis ? errors.nis[0] : ''"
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
                                        Kelas
                                    </label>
                                    <input type="text" name="kelas" x-model="form.kelas"
                                           placeholder="misal: VII 1"
                                           class="w-full rounded-lg border-gray-200 dark:border-gray-700 dark:bg-gray-900/70 text-xs sm:text-sm text-gray-600 dark:text-gray-300" required>
                                </div>
    
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-300 mb-1">
                                        Tanggal Lahir
                                    </label>
                                    <input type="date" name="tanggal_lahir" x-model="form.tanggal_lahir"
                                           class="w-full rounded-lg border-gray-200 dark:border-gray-700 dark:bg-gray-900/70 text-xs sm:text-sm text-gray-600 dark:text-gray-300" required>
                                    <p class="mt-1 text-[10px] text-gray-400">
                                        Password default: tanggal lahir (format ddmmyy), contoh 15-10-2007 → <span class="font-mono">151007</span>.
                                    </p>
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
    
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-300 mb-1">
                                        No. HP (Opsional, bisa di update oleh Siswa)
                                    </label>
                                    <input type="text" name="no_hp" x-model="form.no_hp"
                                           class="w-full rounded-lg border-gray-200 dark:border-gray-700 dark:bg-gray-900/70 text-xs sm:text-sm text-gray-600 dark:text-gray-300">
                                </div>
    
                                <div class="sm:col-span-2">
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-300 mb-1">
                                        Alamat (Opsional, bisa di update oleh Siswa)
                                    </label>
                                    <textarea name="alamat" x-model="form.alamat" rows="2"
                                              class="w-full rounded-lg border-gray-200 dark:border-gray-700 dark:bg-gray-900/70 text-xs sm:text-sm text-gray-600 dark:text-gray-300"></textarea>
                                </div>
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

            {{-- MODAL EDIT SISWA --}}
            <template x-teleport="body">
                <div
                    x-show="showEdit"
                    x-cloak
                    x-effect="document.body.classList.toggle('overflow-hidden', showEdit)"
                    class="fixed inset-0 z-40 flex items-center justify-center bg-black/40 backdrop-blur-sm"
                    >
                    <div
                        {{-- @click.outside="closeModals()" --}}
                        class="w-full max-w-lg mx-4 bg-white dark:bg-gray-900 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 max-h-96 md:max-h-full overflow-scroll md:overflow-hidden"
                    >
                        <div class="px-4 sm:px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
                            <h3 class="text-sm sm:text-base font-semibold text-gray-900 dark:text-gray-100">
                                Edit Data Siswa
                            </h3>
                            <button class="text-gray-400 hover:text-gray-600" @click="closeModals()">✕</button>
                        </div>
    
                        <form method="POST" x-bind:action="editAction" class="px-4 sm:px-6 py-4 space-y-3">
                            @csrf
                            @method('PUT')
                            
                            <input type="hidden" name="form_mode" value="edit">
                            <input type="hidden" name="siswa_id" x-model="form.id">

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-300 mb-1">
                                        NISN
                                    </label>
                                    <input
                                        type="text"
                                        name="nis"
                                        x-model="form.nis"
                                        @input="clearFieldError('nis')"   {{-- ⬅️ hapus error saat user mengubah isi --}}
                                        class="w-full rounded-lg border-gray-200 dark:border-gray-700 dark:bg-gray-900/70 text-xs sm:text-sm text-gray-600 dark:text-gray-300"
                                        required
                                    >

                                    {{-- tampilkan error NIS kalau ada --}}
                                    <p
                                        x-show="errors.nis"
                                        x-text="errors.nis ? errors.nis[0] : ''"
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
                                        Kelas
                                    </label>
                                    <input type="text" name="kelas" x-model="form.kelas"
                                           class="w-full rounded-lg border-gray-200 dark:border-gray-700 dark:bg-gray-900/70 text-xs sm:text-sm text-gray-600 dark:text-gray-300">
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
                                            class="w-full rounded-lg border-gray-200 dark:border-gray-700 dark:bg-gray-900/70 text-xs sm:text-sm text-gray-600 dark:text-gray-300">
                                        <option value="">- Pilih -</option>
                                        <option value="L">Laki-laki</option>
                                        <option value="P">Perempuan</option>
                                    </select>
                                </div>
    
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-300 mb-1">
                                        No. HP
                                    </label>
                                    <input type="text" name="no_hp" x-model="form.no_hp"
                                           class="w-full rounded-lg border-gray-200 dark:border-gray-700 dark:bg-gray-900/70 text-xs sm:text-sm text-gray-600 dark:text-gray-300">
                                </div>
    
                                <div class="sm:col-span-2">
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-300 mb-1">
                                        Alamat
                                    </label>
                                    <textarea name="alamat" x-model="form.alamat" rows="2"
                                              class="w-full rounded-lg border-gray-200 dark:border-gray-700 dark:bg-gray-900/70 text-xs sm:text-sm text-gray-600 dark:text-gray-300"></textarea>
                                </div>

                                {{-- Info + checkbox reset password --}}
                                <p class="mt-1 text-[10px] text-gray-400">
                                    Password default menggunakan tanggal lahir (format <span class="font-mono">ddmmyy</span>),
                                    contoh 15-10-2007 → <span class="font-mono">151007</span>.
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

            {{-- MODAL HAPUS SISWA --}}
            <template x-teleport="body">
                <div
                    x-show="showDelete"
                    x-cloak
                    x-effect="document.body.classList.toggle('overflow-hidden', showDelete)"
                    class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm"
                >
                    <div
                        {{-- @click.outside="closeModals()" --}}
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
                                        Hapus data siswa?
                                    </p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                        Data akun dan profil siswa akan dihapus dari sistem.
                                        Tindakan ini tidak dapat dibatalkan.
                                    </p>
                                    <p class="text-xs text-gray-700 dark:text-gray-200">
                                        Siswa:
                                        <span class="font-semibold" x-text="deleteName"></span>
                                    </p>
                                </div>
                            </div>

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

            {{-- MODAL NOTIFIKASI BERHASIL / GAGAL --}}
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
                                <p class="mt-1 text-[11px] sm:text-xs text-gray-600 dark:text-gray-300" x-text="alertMessage"></p>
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

            {{-- MODAL FILTER--}}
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
                                Filter Siswa
                            </h3>
                            <button class="text-gray-400 hover:text-gray-600" @click="showFilter = false">✕</button>
                        </div>

                        <div class="px-4 sm:px-5 py-4 space-y-4 text-xs sm:text-sm">
                            {{-- Tingkat: VII / VIII / IX --}}
                            <div class="space-y-1">
                                <label class="block font-medium text-gray-700 dark:text-gray-200">
                                    Tingkat
                                </label>
                                <select
                                    x-model="filters.tingkat"
                                    @change="filters.sub_kelas = ''"
                                    class="w-full rounded-lg border border-gray-200 dark:border-gray-700
                                        bg-gray-50 dark:bg-gray-900/70 text-gray-800 dark:text-gray-100
                                        text-xs sm:text-sm"
                                >
                                    <option value="">Semua Tingkat</option>
                                    <template x-for="(subKelasList, tingkatKey) in kelasMeta" :key="tingkatKey">
                                        <option :value="tingkatKey" x-text="tingkatKey"></option>
                                    </template>
                                </select>
                            </div>

                            {{-- Sub Kelas: 1 / 2 / 3 --}}
                            <div class="space-y-1">
                                <label class="block font-medium text-gray-700 dark:text-gray-200">
                                    Sub Kelas
                                </label>
                                <select
                                    x-model="filters.sub_kelas"
                                    class="w-full rounded-lg border border-gray-200 dark:border-gray-700
                                        bg-gray-50 dark:bg-gray-900/70 text-gray-800 dark:text-gray-100
                                        text-xs sm:text-sm"
                                >
                                    <option value="">Semua Sub Kelas</option>

                                    <template x-if="filters.tingkat && kelasMeta[filters.tingkat]">
                                        <template x-for="kode in kelasMeta[filters.tingkat]" :key="kode">
                                            <option :value="kode" x-text="kode"></option>
                                        </template>
                                    </template>
                                </select>
                            </div>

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
        function siswaPage(flash = {}) {
            const hasSuccess = !!flash.success;
            const hasError   = !!flash.error // || !!flash.hasErrors;

            return {
                // modal
                showCreate: false,
                showEdit: false,
                showDelete: false,
                showFilter: false,

                editAction: '',
                deleteAction: '',
                deleteName: '',

                // hasErrorsFromServer: !!flash.hasErrors,
                errors: {},

                // data form
                form: {
                    id: null,
                    nis: '',
                    nama_lengkap: '',
                    kelas: '',
                    tanggal_lahir: '',
                    alamat: '',
                    jenis_kelamin: '',
                    no_hp: '',
                },

                // meta kelas dari controller
                kelasMeta: @js($kelasMeta),

                // filter + search
                search: '',
                perPage: @js(request('per_page', 10)), 
                filters: {
                    tingkat: '',
                    sub_kelas: '',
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
                    // tiap kali 'search' berubah (setelah debounce 400ms), panggil liveSearch
                    this.$watch('search', () => {
                        this.liveSearch();
                    });
                    // simpan error dari server (buat live clear)
                    this.errors = flash.serverErrors || {};

                    if (flash.hasErrors && flash.oldForm) {
                        const mode    = flash.oldForm.form_mode || 'create';
                        const siswaId = flash.oldForm.siswa_id || null;

                        // isi form dari old()
                        this.form.id            = siswaId;
                        this.form.nis           = flash.oldForm.nis ?? '';
                        this.form.nama_lengkap  = flash.oldForm.nama_lengkap ?? '';
                        this.form.kelas         = flash.oldForm.kelas ?? '';
                        this.form.tanggal_lahir = flash.oldForm.tanggal_lahir ?? '';
                        this.form.alamat        = flash.oldForm.alamat ?? '';
                        this.form.jenis_kelamin = flash.oldForm.jenis_kelamin ?? '';
                        this.form.no_hp         = flash.oldForm.no_hp ?? '';

                        if (mode === 'edit') {
                            // buka modal EDIT
                            this.showEdit   = true;
                            this.showCreate = false;

                            // set action edit
                            if (siswaId) {
                                this.editAction = '{{ url('admin/siswa') }}' + '/' + siswaId;
                            }
                        } else {
                            // default: buka modal TAMBAH
                            this.showCreate = true;
                            this.showEdit   = false;
                        }
                    }
                },

                // ===== FORM =====
                resetForm() {
                    this.form = {
                        id: null,
                        nis: '',
                        nama_lengkap: '',
                        kelas: '',
                        tanggal_lahir: '',
                        alamat: '',
                        jenis_kelamin: '',
                        no_hp: '',
                    };
                    this.errors = {};  
                },

                openCreate() {
                    this.resetForm();
                    this.showCreate = true;
                    this.showEdit   = false;
                    this.showDelete = false;
                },

                openEdit(row) {
                    this.form.id            = row.id;
                    this.form.nis           = row.nis ?? '';
                    this.form.nama_lengkap  = row.nama_lengkap ?? '';
                    this.form.kelas         = row.kelas ?? '';
                    // sudah Y-m-d dari Blade, jadi langsung pakai
                    this.form.tanggal_lahir = row.tanggal_lahir ?? '';
                    this.form.alamat        = row.alamat ?? '';
                    this.form.jenis_kelamin = row.jenis_kelamin ?? '';
                    this.form.no_hp         = row.no_hp ?? '';

                    this.editAction = '{{ url('admin/siswa') }}' + '/' + row.id;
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
                    this.errors = {}
                },

                clearFieldError(field) {
                    if (this.errors && this.errors[field]) {
                        delete this.errors[field];
                    }
                },
                

                // ===== FILTER =====
                resetFilter() {
                    this.filters.tingkat = '';
                    this.filters.sub_kelas = '';
                    this.filters.jenis_kelamin = '';
                },


                applyFilter() {
                    this.currentPage = 1;
                    this.liveSearch();
                    this.showFilter = false;
                },

                changePerPage() {
                    // kalau user ganti jumlah baris → balik ke halaman 1
                    this.liveSearch(1);
                },

                // ===== LIVE SEARCH + FILTER =====
                liveSearch(page = null) {
                    const params = new URLSearchParams({
                        search: this.search || '',
                        tingkat: this.filters.tingkat || '',
                        nomor: this.filters.sub_kelas || '',
                        jenis_kelamin: this.filters.jenis_kelamin || '',
                        per_page: this.perPage || 10,   // 👈 kirim ke backend
                    });

                    if (page) {
                        params.append('page', page);
                    }

                    fetch("{{ route('admin.siswa.search') }}?" + params.toString())
                        .then(res => res.text())
                        .then(html => {
                            document.getElementById('table-wrapper').innerHTML = html;
                        });
                },

                hasActiveFilter() {
                    return !!(
                        this.filters.tingkat ||
                        this.filters.jurusan ||
                        this.filters.nomor ||
                        this.filters.jenis_kelamin
                    );
                },

                clearFilter(field) {
                    if (field === 'tingkat') {
                        this.filters.tingkat = '';
                        this.filters.sub_kelas   = '';
                    } else {
                        this.filters[field] = '';
                    }

                    this.liveSearch();
                },
            }
        }
    </script>
    @endpush


</x-app-layout>
