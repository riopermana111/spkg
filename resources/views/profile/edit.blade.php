<x-app-layout title="Profil Saya">
    <div class="py-20 lg:py-10">
        <div
            x-data="{
                    showAlert: {{ session('status') || $errors->any() ? 'true' : 'false' }},
                    alertType: @js($errors->any() ? 'error' : (session('status') ? 'success' : 'success')),
                    alertTitle: @js(
                        $errors->any()
                            ? 'Terjadi Kesalahan'
                            : (session('status') === 'profile-updated'
                                ? 'Profil Diperbarui'
                                : (session('status') === 'password-updated'
                                    ? 'Password Diperbarui'
                                    : ''))
                    ),
                    alertMessage: @js(
                        $errors->any()
                            ? $errors->first()
                            : (session('status') === 'profile-updated'
                                ? 'Profil berhasil diperbarui.'
                                : (session('status') === 'password-updated'
                                    ? 'Password berhasil diperbarui.'
                                    : ''))
                    ),
                }"
            class="card-container mx-auto px-3 lg:px-8 space-y-6">
            {{-- HEADER --}}
            <div class="pb-4 border-b border-gray-200 dark:border-gray-800">
                <h1 class="text-xl lg:text-2xl font-bold text-gray-900 dark:text-gray-100">
                    Profil Saya
                </h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Kelola informasi akun dan data diri sesuai peran Anda di sistem.
                </p>
            </div>

            @php
                $role = $user->role;
                $loginLabel = $role === 'siswa'
                    ? 'NIS'
                    : ($role === 'guru' ? 'NIP' : 'Username');
            @endphp

            <div class="grid gap-6 lg:grid-cols-3">
                {{-- KOLOM KIRI: AKUN + PASSWORD --}}
                <div class="space-y-6 lg:col-span-1">

                    {{-- INFORMASI AKUN UMUM --}}
                    <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 
                                p-5 space-y-5 shadow-sm hover:shadow-md transition-all duration-300">
                        <h2 class="text-sm font-semibold text-gray-900 dark:text-gray-100 flex items-center gap-2">
                            <span class="inline-flex h-7 w-7 items-center justify-center rounded-full 
                                         bg-indigo-100 dark:bg-indigo-900/40 
                                         text-[11px] text-indigo-700 dark:text-indigo-200 font-bold">
                                1
                            </span>
                            <span>Informasi Akun</span>
                        </h2>

                        <form method="POST" action="{{ route('profile.update', ['role' => auth()->user()->role]) }}" class="space-y-4">
                            @csrf
                            @method('PATCH')

                            <div>
                                <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                                    Nama
                                </label>
                                <input
                                    type="text"
                                    name="name"
                                    value="{{ old('name', $user->name) }}"
                                    disabled
                                    class="w-full rounded-xl border border-gray-200 dark:border-gray-800 text-sm
                                                       bg-gray-50 dark:bg-gray-950 text-gray-500 dark:text-gray-400 px-3 py-2"
                                >
                                @error('name')
                                    <p class="mt-1 text-[11px] text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid gap-3 sm:grid-cols-2">
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                                        Username
                                    </label>
                                    <input
                                        type="text"
                                        value="{{ $user->login_id }}"
                                        disabled
                                        class="w-full rounded-xl border border-gray-200 dark:border-gray-800 text-xs
                                               bg-gray-50 dark:bg-gray-950 text-gray-500 dark:text-gray-400 px-3 py-2"
                                    >
                                </div>

                                <div>
                                    <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                                        Role
                                    </label>
                                    <input
                                        type="text"
                                        value="{{ strtoupper($user->role) }}"
                                        disabled
                                        class="w-full rounded-xl border border-gray-200 dark:border-gray-800 text-xs
                                               bg-gray-50 dark:bg-gray-950 text-gray-500 dark:text-gray-400 px-3 py-2"
                                    >
                                </div>
                            </div>

                            <p class="text-[10px] text-gray-400 dark:text-gray-500">
                                {{ $loginLabel }} digunakan sebagai ID login dan tidak dapat diubah dari halaman ini.
                            </p>

                            {{-- <div class="flex justify-end pt-1">
                                <button
                                    type="submit"
                                    class="px-4 py-2 rounded-xl text-xs font-semibold
                                           bg-indigo-600 hover:bg-indigo-700 text-white
                                           shadow-sm hover:shadow transition-all"
                                >
                                    Simpan Informasi Akun
                                </button>
                            </div> --}}
                        </form>
                    </div>

                    {{-- GANTI PASSWORD --}}
                    <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 
                                p-5 space-y-5 shadow-sm hover:shadow-md transition-all duration-300">
                        <h2 class="text-sm font-semibold text-gray-900 dark:text-gray-100 flex items-center gap-2">
                            <span class="inline-flex h-7 w-7 items-center justify-center rounded-full 
                                         bg-rose-100 dark:bg-rose-900/30 
                                         text-[11px] text-rose-700 dark:text-rose-200 font-bold">
                                2
                            </span>
                            <span>Keamanan Akun</span>
                        </h2>

                        <form method="POST" action="{{ route('profile.password', ['role' => auth()->user()->role]) }}" class="space-y-4">
                            @csrf
                            @method('PUT')

                            <div x-data="{ show: false, value: '' }">
                                <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                                    Password Saat Ini
                                </label>

                                <div class="relative">
                                    <input
                                        :type="show ? 'text' : 'password'"
                                        x-model="value"
                                        name="current_password"
                                        class="w-full rounded-xl border border-gray-300 dark:border-gray-700 
                                            bg-white dark:bg-gray-900 text-sm px-3 py-2.5 pr-10
                                            focus:ring-2 focus:ring-rose-500/30 focus:border-rose-500
                                            transition-all dark:text-gray-100"
                                    >

                                    <!-- Tombol mata muncul hanya jika input tidak kosong -->
                                    <button
                                        type="button"
                                        x-show="value.length > 0"
                                        @click="show = !show"
                                        class="absolute inset-y-0 right-3 flex items-center text-gray-500 dark:text-gray-400"
                                    >
                                        <!-- Eye (show) -->
                                        <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M2.25 12s3.75-7.5 9.75-7.5 9.75 7.5 9.75 7.5-3.75 7.5-9.75 7.5S2.25 12 2.25 12z" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>

                                        <!-- Eye-Off (hide) -->
                                        <svg x-show="show" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M3 3l18 18M9.88 9.88A3 3 0 0114.12 14.12M6.69 6.69C4.94 8.06 3.75 10 3.75 12c0 0 3.75 7.5 9.75 7.5 2.01 0 3.84-.53 5.44-1.4M12 4.5c2.01 0 3.84.53 5.44 1.4" />
                                        </svg>
                                    </button>
                                </div>
                            </div>



                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div x-data="{ show: false, value: '' }">
                                    <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                                        Password Baru
                                    </label>

                                    <div class="relative">
                                        <input
                                            :type="show ? 'text' : 'password'"
                                            x-model="value"
                                            name="password"
                                            class="w-full rounded-xl border border-gray-300 dark:border-gray-700 
                                                bg-white dark:bg-gray-900 text-sm px-3 py-2.5 pr-10
                                                focus:ring-2 focus:ring-rose-500/30 focus:border-rose-500
                                                transition-all dark:text-gray-100"
                                        >

                                        <button
                                            type="button"
                                            x-show="value.length > 0"
                                            @click="show = !show"
                                            class="absolute inset-y-0 right-3 flex items-center text-gray-500 dark:text-gray-400"
                                        >
                                            <!-- eye -->
                                            <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M2.25 12s3.75-7.5 9.75-7.5 9.75 7.5 9.75 7.5-3.75 7.5-9.75 7.5S2.25 12 2.25 12z" />
                                                <circle cx="12" cy="12" r="3" />
                                            </svg>

                                            <!-- eye-off -->
                                            <svg x-show="show" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M3 3l18 18M9.88 9.88A3 3 0 0114.12 14.12M6.69 6.69C4.94 8.06 3.75 10 3.75 12c0 0 3.75 7.5 9.75 7.5 2.01 0 3.84-.53 5.44-1.4M12 4.5c2.01 0 3.84.53 5.44 1.4" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                <div x-data="{ show: false, value: '' }">
                                <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                                    Konfirmasi Password Baru
                                </label>

                                <div class="relative">
                                    <input
                                        :type="show ? 'text' : 'password'"
                                        x-model="value"
                                        name="password_confirmation"
                                        class="w-full rounded-xl border border-gray-300 dark:border-gray-700 
                                            bg-white dark:bg-gray-900 text-sm px-3 py-2.5 pr-10
                                            focus:ring-2 focus:ring-rose-500/30 focus:border-rose-500
                                            transition-all dark:text-gray-100"
                                    >

                                    <button
                                        type="button"
                                        x-show="value.length > 0"
                                        @click="show = !show"
                                        class="absolute inset-y-0 right-3 flex items-center text-gray-500 dark:text-gray-400"
                                    >
                                        <!-- eye -->
                                        <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M2.25 12s3.75-7.5 9.75-7.5 9.75 7.5 9.75 7.5-3.75 7.5-9.75 7.5S2.25 12 2.25 12z" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>

                                        <!-- eye-off -->
                                        <svg x-show="show" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M3 3l18 18M9.88 9.88A3 3 0 0114.12 14.12M6.69 6.69C4.94 8.06 3.75 10 3.75 12c0 0 3.75 7.5 9.75 7.5 2.01 0 3.84-.53 5.44-1.4M12 4.5c2.01 0 3.84.53 5.44 1.4" />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            </div>

                            <div class="flex justify-between items-center pt-1">
                                <p class="text-[10px] text-gray-400 dark:text-gray-500">
                                    Gunakan password yang kuat dan jangan dibagikan ke siapa pun.
                                </p>
                                <button
                                    type="submit"
                                    class="px-4 py-2 rounded-xl text-xs font-semibold
                                           bg-rose-600 hover:bg-rose-700 text-white
                                           shadow-sm hover:shadow transition-all"
                                >
                                    Update Password
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- KOLOM KANAN: DATA ROLE SPESIFIK (HANYA SISWA & GURU) --}}
                @if(in_array($role, ['siswa', 'guru']))
                    <div class="lg:col-span-2">
                        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 
                                    p-5 space-y-5 shadow-sm hover:shadow-md transition-all duration-300">

                            <h2 class="text-sm font-semibold text-gray-900 dark:text-gray-100 flex items-center gap-2">
                                <span class="inline-flex h-7 w-7 items-center justify-center rounded-full 
                                             bg-emerald-100 dark:bg-emerald-900/30 
                                             text-[11px] text-emerald-700 dark:text-emerald-200 font-bold">
                                    3
                                </span>
                                <span>Data {{ strtoupper($role) }}</span>
                            </h2>

                            <form method="POST" action="{{ route('profile.update', ['role' => auth()->user()->role]) }}" class="space-y-4">
                                @csrf
                                @method('PATCH')

                                {{-- bawa nama sekarang supaya lolos validasi, walaupun tidak diedit di form ini --}}
                                <input type="hidden" name="name" value="{{ old('name', $user->name) }}">

                                @if($role === 'siswa' && $siswa)
                                    <div class="grid gap-4 sm:grid-cols-2">
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                                                NISN
                                            </label>
                                            <input
                                                type="text"
                                                value="{{ $siswa->nis }}"
                                                disabled
                                                class="w-full rounded-xl border border-gray-200 dark:border-gray-800 text-sm
                                                       bg-gray-50 dark:bg-gray-950 text-gray-500 dark:text-gray-400 px-3 py-2"
                                            >
                                        </div>

                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                                                Kelas
                                            </label>
                                            <input
                                                type="text"
                                                name="kelas"
                                                value="{{ old('kelas', $siswa->kelas) }}"
                                                disabled
                                                class="w-full rounded-xl border border-gray-200 dark:border-gray-800 text-sm
                                                     bg-gray-50 dark:bg-gray-950 text-gray-500 dark:text-gray-400 px-3 py-2"
                                            >
                                            @error('kelas')
                                                <p class="mt-1 text-[11px] text-red-500">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="grid gap-4 sm:grid-cols-2">
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                                                Jenis Kelamin
                                            </label>
                                            <select
                                                name="jenis_kelamin"
                                                class="w-full rounded-xl border border-gray-300 dark:border-gray-700 
                                                       bg-white dark:bg-gray-900 text-sm px-3 py-2.5
                                                       focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500
                                                       transition-all dark:text-gray-100"
                                            >
                                                <option value="">Pilih</option>
                                                <option value="L" @selected(old('jenis_kelamin', $siswa->jenis_kelamin) === 'L')>Laki-laki</option>
                                                <option value="P" @selected(old('jenis_kelamin', $siswa->jenis_kelamin) === 'P')>Perempuan</option>
                                            </select>
                                            @error('jenis_kelamin')
                                                <p class="mt-1 text-[11px] text-red-500">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                                                Tanggal Lahir
                                            </label>
                                            <input
                                                type="date"
                                                name="tanggal_lahir"
                                                value="{{ old('tanggal_lahir', $siswa && $siswa->tanggal_lahir ? $siswa->tanggal_lahir->format('Y-m-d') : '') }}"
                                                class="w-full rounded-xl border border-gray-300 dark:border-gray-700 
                                                       bg-white dark:bg-gray-900 text-sm px-3 py-2.5
                                                       focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500
                                                       transition-all dark:text-gray-100"
                                            >
                                            @error('tanggal_lahir')
                                                <p class="mt-1 text-[11px] text-red-500">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="grid gap-4 sm:grid-cols-2">
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                                                No. HP
                                            </label>
                                            <input
                                                type="text"
                                                name="no_hp"
                                                value="{{ old('no_hp', $siswa->no_hp) }}"
                                                class="w-full rounded-xl border border-gray-300 dark:border-gray-700 
                                                       bg-white dark:bg-gray-900 text-sm px-3 py-2.5
                                                       focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500
                                                       transition-all dark:text-gray-100"
                                            >
                                            @error('no_hp')
                                                <p class="mt-1 text-[11px] text-red-500">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                                                Alamat
                                            </label>
                                            <textarea
                                                name="alamat"
                                                rows="2"
                                                class="w-full rounded-xl border border-gray-300 dark:border-gray-700 
                                                       bg-white dark:bg-gray-900 text-sm px-3 py-2.5
                                                       focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500
                                                       transition-all dark:text-gray-100"
                                            >{{ old('alamat', $siswa->alamat) }}</textarea>
                                            @error('alamat')
                                                <p class="mt-1 text-[11px] text-red-500">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>

                                @elseif($role === 'guru' && $guru)
                                    <div class="grid gap-4 sm:grid-cols-2">
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                                                NIP
                                            </label>
                                            <input
                                                type="text"
                                                value="{{ $guru->nip }}"
                                                disabled
                                                class="w-full rounded-xl border border-gray-200 dark:border-gray-800 text-sm
                                                       bg-gray-50 dark:bg-gray-950 text-gray-500 dark:text-gray-400 px-3 py-2"
                                            >
                                        </div>

                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                                                Jenis Kelamin
                                            </label>
                                            <select
                                                name="jenis_kelamin"
                                                class="w-full rounded-xl border border-gray-300 dark:border-gray-700 
                                                       bg-white dark:bg-gray-900 text-sm px-3 py-2.5
                                                       focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500
                                                       transition-all dark:text-gray-100"
                                            >
                                                <option value="" disabled>Pilih</option>
                                                <option value="L" @selected(old('jenis_kelamin', $guru->jenis_kelamin) === 'L')>Laki-laki</option>
                                                <option value="P" @selected(old('jenis_kelamin', $guru->jenis_kelamin) === 'P')>Perempuan</option>
                                            </select>
                                            @error('jenis_kelamin')
                                                <p class="mt-1 text-[11px] text-red-500">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                                            Mata Pelajaran Diampu
                                        </label>
                                        <textarea
                                            name="pengampu_mata_pelajaran"
                                            rows="2"
                                            class="w-full rounded-xl border border-gray-300 dark:border-gray-700 
                                                   bg-white dark:bg-gray-900 text-sm px-3 py-2.5
                                                   focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500
                                                   transition-all dark:text-gray-100"
                                            placeholder="Contoh: Matematika, IPA Terpadu, Informatika"
                                            >{{ old(
                                            'pengampu_mata_pelajaran',
                                            is_array($guru->pengampu_mata_pelajaran)
                                                ? implode(', ', $guru->pengampu_mata_pelajaran)
                                                : $guru->pengampu_mata_pelajaran
                                            ) }}
                                        </textarea>
                                        {{-- Informasi penggunaan koma --}}
                                        <p class="mt-0 text-[11px] text-gray-500 dark:text-gray-400">
                                            Pisahkan setiap Mata Pelajaran dengan tanda koma (,)
                                        </p>
                                        @error('pengampu_mata_pelajaran')
                                            <p class="mt-1 text-[11px] text-red-500">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    {{-- KELAS YANG DIAMPU --}}
                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                                            Kelas yang Diampu
                                        </label>
                                        <textarea
                                            name="kelas_yang_diampu"
                                            rows="2"
                                            class="w-full rounded-xl border border-gray-300 dark:border-gray-700 
                                                bg-white dark:bg-gray-900 text-sm px-3 py-2.5
                                                focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500
                                                transition-all dark:text-gray-100"
                                            placeholder="Contoh: VII 1, VII 2, VIII 3"
                                        >{{ old(
                                                'kelas_yang_diampu',
                                                is_array($guru->kelas_yang_diampu)
                                                    ? implode(', ', $guru->kelas_yang_diampu)
                                                    : $guru->kelas_yang_diampu
                                            ) }}</textarea>
                                        {{-- Informasi penggunaan koma --}}
                                        <p class="mt-0 text-[11px] text-gray-500 dark:text-gray-400">
                                            Pisahkan setiap kelas dengan tanda koma (,)
                                        </p>

                                        @error('kelas_yang_diampu')
                                            <p class="mt-1 text-[11px] text-red-500">{{ $message }}</p>
                                        @enderror
                                    </div>


                                    <div class="grid gap-4 sm:grid-cols-2">
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                                                Tanggal Lahir
                                            </label>
                                            <input
                                                type="date"
                                                name="tanggal_lahir"
                                                value="{{ old('tanggal_lahir', $guru && $guru->tanggal_lahir ? $guru->tanggal_lahir->format('Y-m-d') : '') }}"
                                                class="w-full rounded-xl border border-gray-300 dark:border-gray-700 
                                                       bg-white dark:bg-gray-900 text-sm px-3 py-2.5
                                                       focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500
                                                       transition-all dark:text-gray-100"
                                            >
                                            @error('tanggal_lahir')
                                                <p class="mt-1 text-[11px] text-red-500">{{ $message }}</p>
                                            @enderror
                                        </div>

                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1.5">
                                                No. HP
                                            </label>
                                            <input
                                                type="text"
                                                name="no_hp"
                                                value="{{ old('no_hp', $guru->no_hp) }}"
                                                class="w-full rounded-xl border border-gray-300 dark:border-gray-700 
                                                       bg-white dark:bg-gray-900 text-sm px-3 py-2.5
                                                       focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500
                                                       transition-all dark:text-gray-100"
                                            >
                                            @error('no_hp')
                                                <p class="mt-1 text-[11px] text-red-500">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>

                                    @php
                                        $isSiswa = auth()->user()->role === 'siswa';
                                    @endphp

                                    {{-- Bagian Alamat hanya muncul kalau role = siswa --}}
                                    @if($isSiswa)
                                        <div class="sm:col-span-2">
                                            <label class="block text-xs font-medium text-gray-600 dark:text-gray-300 mb-1">
                                                Alamat
                                            </label>
                                            <textarea
                                                name="alamat"
                                                x-model="form.alamat"
                                                rows="2"
                                                class="w-full rounded-lg border-gray-200 dark:border-gray-700 dark:bg-gray-900/70
                                                    text-xs sm:text-sm text-gray-600 dark:text-gray-300"></textarea>
                                        </div>
                                    @endif

                                @endif

                                <div class="flex justify-end pt-2">
                                    <button
                                        type="submit"
                                        class="px-4 py-2 rounded-xl text-xs font-semibold
                                               bg-emerald-600 hover:bg-emerald-700 text-white
                                               shadow-sm hover:shadow transition-all"
                                    >
                                        Update Data
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif    
            </div>

            {{-- MODAL NOTIFIKASI BERHASIL / GAGAL --}}
            <template x-teleport="body">
                <div
                    x-show="showAlert"
                    x-cloak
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
        </div>
    </div>
</x-app-layout>
