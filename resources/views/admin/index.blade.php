<x-app-layout title="Manajemen Admin">

    <div class="py-20 lg:py-10">
        <div
            x-data="{
                showCreate: {{ $errors->any() ? 'true' : 'false' }},
                showEdit: false,
                showDelete: false,

                // NOTIF (selaras dengan siswa)
                showAlert: {{ session('success') || $errors->any() ? 'true' : 'false' }},
                alertType: @js(session('success') ? 'success' : ($errors->any() ? 'error' : 'success')),
                alertTitle: @js(session('success') ? 'Berhasil' : ($errors->any() ? 'Terjadi Kesalahan' : '')),
                alertMessage: @js(
                    session('success')
                        ?? ($errors->any() ? $errors->first() : '')
                ),

                // Hapus admin
                deleteName: '',
                deleteAction: '',

                editForm: {
                    id: '',
                    login_id: '',
                    nama_lengkap: '',
                    jabatan: '',
                },

                openEdit(admin) {
                    this.editForm = { ...admin };
                    this.showEdit = true;
                },

                openDelete(id, name) {
                    this.deleteName   = name;
                    this.deleteAction = `/admin/manajemen-admin/${id}`;
                    this.showDelete   = true;
                },

                closeModals() {
                    this.showDelete = false;
                }
    }"

            class="card-container mx-auto px-3 lg:px-8 space-y-6"
            >

            {{-- HEADER --}}
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
                <div>
                    <h1 class="text-lg lg:text-xl font-semibold text-gray-900 dark:text-gray-100">
                        Manajemen Admin
                    </h1>
                    <p class="mt-1 text-xs lg:text-sm text-gray-500 dark:text-gray-400">
                        Kelola akun admin: tambah, ubah, dan hapus.
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        @click="showCreate = true"
                        class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2 text-xs lg:text-sm font-semibold text-white
                               shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-1"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"
                                  d="M12 4v16m8-8H4"/>
                        </svg>
                        Tambah Admin
                    </button>
                </div>
            </div>

            {{-- TABEL LIST ADMIN --}}
            <div class="rounded-2xl border border-gray-200 bg-white shadow-sm
                        dark:border-gray-800 dark:bg-gray-900/80 overflow-hidden">
                <div class="border-b border-gray-100 dark:border-gray-800 px-4 py-3">
                    <h2 class="text-sm font-semibold text-gray-800 dark:text-gray-100">
                        Daftar Admin
                    </h2>
                </div>

                <div class="overflow-x-auto mx-2">
                    <table class="min-w-full text-left text-xs">
                        <thead class="bg-gray-50 dark:bg-gray-900/80">
                            <tr class="text-[11px] uppercase tracking-wide text-gray-500 dark:text-gray-400">
                                <th class="px-4 py-2">Login ID</th>
                                <th class="px-4 py-2">Nama</th>
                                <th class="px-4 py-2">Jabatan</th>
                                <th class="px-4 py-2 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800 text-[13px]">
                            @forelse ($admins as $admin)
                                <tr class="hover:bg-gray-50/80 dark:hover:bg-gray-800/60 transition">
                                    <td class="px-4 py-2 text-gray-800 dark:text-gray-100">
                                        {{ $admin->user->login_id ?? '-' }}
                                    </td>

                                    <td class="px-4 py-2 text-gray-800 dark:text-gray-100">
                                        {{ $admin->nama_lengkap ?? '-' }}
                                    </td>

                                    <td class="px-4 py-2 text-gray-700 dark:text-gray-200">
                                        {{ $admin->jabatan ?? '-' }}
                                    </td>

                                    <td class="px-4 py-2">
                                        <div class="flex items-center justify-center gap-2">

                                            {{-- tombol EDIT (tetap) --}}
                                            <button
                                                type="button"
                                                @click.prevent="openEdit(@js([
                                                    'id'           => $admin->id,
                                                    'login_id'     => $admin->user->login_id,
                                                    'nama_lengkap' => $admin->nama_lengkap,
                                                    'jabatan'      => $admin->jabatan,
                                                ]))"
                                                class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg
                                                    bg-indigo-50 text-indigo-600 hover:bg-indigo-100
                                                    dark:bg-indigo-900/30 dark:text-indigo-300 dark:hover:bg-indigo-900/50
                                                    text-[11px] font-medium transition"
                                            >
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                        d="M12 20h9M16.5 3.5l4 4L7 21H3v-4L16.5 3.5z" />
                                                </svg>
                                                Edit
                                            </button>

                                            {{-- tombol HAPUS pakai modal --}}
                                            <button
                                                type="button"
                                                @click="openDelete({{ $admin->id }}, @js($admin->nama_lengkap))"
                                                class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg
                                                    bg-red-50 text-red-600 hover:bg-red-100
                                                    dark:bg-red-900/30 dark:text-red-300 dark:hover:bg-red-900/50
                                                    text-[11px] font-medium transition"
                                            >
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                        d="M6 7h12M9 7v10m6-10v10M4 7h16l-1 12a2 2 0 01-2 2H7a2 2 0 01-2-2L4 7z" />
                                                </svg>
                                                Hapus
                                            </button>

                                        </div>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-4 text-center text-xs text-gray-500 dark:text-gray-400">
                                        Belum ada admin terdaftar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                </div>

                <div class="px-4 py-3 border-t border-gray-100 dark:border-gray-800">
                    {{ $admins->links() }}
                </div>
            </div>

            {{-- MODAL TAMBAH ADMIN --}}
            <template x-teleport="body">
                <div
                    x-show="showCreate"
                    x-cloak
                    class="fixed inset-0 z-40 flex items-center justify-center bg-black/40 backdrop-blur-sm"
                >
                    <div
                        @click.outside="showCreate = false"
                        class="w-full max-w-lg mx-4 bg-white dark:bg-gray-900 rounded-2xl shadow-xl
                               border border-gray-200 dark:border-gray-700 max-h-[85vh] overflow-y-auto"
                    >
                        {{-- Header modal --}}
                        <div class="px-4 sm:px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
                            <div>
                                <h3 class="text-sm sm:text-base font-semibold text-gray-900 dark:text-gray-100">
                                    Tambah Akun Admin
                                </h3>
                                <p class="text-[11px] text-gray-500 dark:text-gray-400 mt-0.5">
                                    Isi data untuk membuat akun admin baru.
                                </p>
                            </div>
                            <button
                                type="button"
                                @click="showCreate = false"
                                class="rounded-full p-1.5 text-gray-400 hover:text-gray-700 hover:bg-gray-100
                                       dark:text-gray-500 dark:hover:text-gray-200 dark:hover:bg-gray-800"
                            >
                                ✕
                            </button>
                        </div>

                        {{-- Body modal: form --}}
                        <form method="POST" action="{{ route('admin.store') }}" class="px-4 sm:px-6 py-4 space-y-3">
                            @csrf

                            {{-- Kalau mau bedakan error form ini, bisa tambah input hidden _from --}}
                            {{-- <input type="hidden" name="_from" value="create_admin"> --}}

                            <div class="space-y-3">
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-300">
                                        Nama Lengkap
                                    </label>
                                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}"
                                        class="mt-1 w-full rounded-xl border-gray-300 text-sm
                                               dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                        required>
                                    @error('nama_lengkap')
                                        <p class="mt-1 text-[11px] text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-300">
                                        Jabatan (opsional)
                                    </label>
                                    <input type="text" name="jabatan" value="{{ old('jabatan') }}"
                                           class="mt-1 w-full rounded-xl border-gray-300 text-sm
                                                  dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100">
                                    @error('jabatan')
                                        <p class="mt-1 text-[11px] text-red-500">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-300">
                                            Password
                                        </label>
                                        <input type="password" name="password"
                                            class="mt-1 w-full rounded-xl border-gray-300 text-sm
                                                   dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                            required>
                                        @error('password')
                                            <p class="mt-1 text-[11px] text-red-500">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-300">
                                            Konfirmasi Password
                                        </label>
                                        <input type="password" name="password_confirmation"
                                            class="mt-1 w-full rounded-xl border-gray-300 text-sm
                                                   dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                            required>
                                    </div>
                                </div>
                            </div>

                            <div class="pt-3 flex items-center justify-end gap-2">
                                <button type="button"
                                        @click="showCreate = false"
                                        class="rounded-xl border border-gray-300 px-4 py-2 text-xs font-medium text-gray-600
                                               hover:bg-gray-100 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">
                                    Batal
                                </button>
                                <button type="submit"
                                        class="rounded-xl bg-indigo-600 px-4 py-2 text-xs font-semibold text-white
                                               hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-1">
                                    Simpan Admin
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </template>

            {{-- MODAL EDIT ADMIN --}}
            <template x-teleport="body">
                <div
                    x-show="showEdit"
                    x-cloak
                    class="fixed inset-0 z-40 flex items-center justify-center bg-black/40 backdrop-blur-sm"
                >
                    <div
                        @click.outside="showEdit = false"
                        class="w-full max-w-lg mx-4 bg-white dark:bg-gray-900 rounded-2xl shadow-xl
                            border border-gray-200 dark:border-gray-700 max-h-[85vh] overflow-y-auto"
                    >
                        {{-- Header --}}
                        <div class="px-4 sm:px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
                            <div>
                                <h3 class="text-sm sm:text-base font-semibold text-gray-900 dark:text-gray-100">
                                    Edit Akun Admin
                                </h3>
                                <p class="text-[11px] text-gray-500 dark:text-gray-400 mt-0.5">
                                    Ubah informasi admin.
                                </p>
                            </div>
                            <button
                                type="button"
                                @click="showEdit = false"
                                class="rounded-full p-1.5 text-gray-400 hover:text-gray-700 hover:bg-gray-100
                                    dark:text-gray-500 dark:hover:text-gray-200 dark:hover:bg-gray-800"
                            >
                                ✕
                            </button>
                        </div>

                        {{-- Form --}}
                        <form :action="`/admin/manajemen-admin/${editForm.id}`" method="POST" class="px-4 sm:px-6 py-4 space-y-3">
                            @csrf
                            @method('PUT')

                            <div class="space-y-3">

                                {{-- Login ID --}}
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-300">Login ID</label>

                                    {{-- tampil tapi tidak bisa diubah --}}
                                    <input type="text"
                                        x-model="editForm.login_id"
                                        disabled
                                        class="mt-1 w-full rounded-xl border-gray-300 text-sm bg-gray-100
                                            dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400
                                            cursor-not-allowed select-none"
                                    >

                                    {{-- hidden dikirim ke backend --}}
                                    <input type="hidden"
                                        name="login_id"
                                        x-model="editForm.login_id">
                                </div>


                                {{-- Nama --}}
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-300">Nama Lengkap</label>
                                    <input type="text"
                                        name="nama_lengkap"
                                        x-model="editForm.nama_lengkap"
                                        class="mt-1 w-full rounded-xl border-gray-300 text-sm
                                                dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                        required>
                                </div>

                                {{-- Jabatan --}}
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 dark:text-gray-300">Jabatan</label>
                                    <input type="text"
                                        name="jabatan"
                                        x-model="editForm.jabatan"
                                        class="mt-1 w-full rounded-xl border-gray-300 text-sm
                                                dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100">
                                </div>

                                {{-- Password opsional --}}
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-300">Password Baru</label>
                                        <input type="password"
                                            name="password"
                                            class="mt-1 w-full rounded-xl border-gray-300 text-sm
                                                    dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100">
                                    </div>

                                    <div>
                                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-300">Konfirmasi</label>
                                        <input type="password"
                                            name="password_confirmation"
                                            class="mt-1 w-full rounded-xl border-gray-300 text-sm
                                                    dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100">
                                    </div>
                                </div>

                            </div>

                            <div class="pt-3 flex items-center justify-end gap-2">
                                <button type="button"
                                        @click="showEdit = false"
                                        class="rounded-xl border border-gray-300 px-4 py-2 text-xs font-medium text-gray-600
                                            hover:bg-gray-100 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">
                                    Batal
                                </button>
                                <button type="submit"
                                        class="rounded-xl bg-indigo-600 px-4 py-2 text-xs font-semibold text-white
                                            hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-1">
                                    Simpan Perubahan
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </template>

            {{-- MODAL HAPUS ADMIN --}}
            <template x-teleport="body">
                <div
                    x-show="showDelete"
                    x-cloak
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
                                        Hapus data admin?
                                    </p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                        Data akun dan profil admin akan dihapus dari sistem.
                                        Tindakan ini tidak dapat dibatalkan.
                                    </p>
                                    <p class="text-xs text-gray-700 dark:text-gray-200">
                                        Admin:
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
