<div class="min-h-screen bg-gray-100 dark:bg-[#050816] flex">

    {{-- BACKDROP MOBILE KETIKA SIDEBAR OPEN --}}
    <div
        class="fixed inset-0 bg-black/40 lg:hidden z-20
               transition-opacity duration-150"
        x-show="sidebarOpen"
        x-transition.opacity.duration.150ms
        @click="toggleSidebar()"   {{-- klik area gelap buat nutup sidebar --}}
    >
    </div>
    
    {{-- SIDEBAR --}}
    <aside
        class="fixed inset-y-0 left-0 z-30
            bg-white border-gray-200      {{-- mode terang --}}
            dark:bg-[#050816] dark:border-slate-800  {{-- mode gelap --}}
            shadow-sm overflow-hidden
            transition-all duration-300 ease-out
            lg:transition-[width]"
        :class="sidebarOpen
            ? 'w-64 translate-x-0 lg:w-64'      {{-- open: mobile overlay full, desktop 256px --}}
            : '-translate-x-full w-64 lg:translate-x-0 lg:w-20'  {{-- close: mobile sembunyi, desktop 80px --}}
        "
    >
        {{-- HEADER: LOGO (saat open) + TOGGLE --}}
        <div class="h-16 flex items-center px-3"
            :class="sidebarOpen ? 'justify-between' : 'justify-center'">

            {{-- Logo + judul hanya saat sidebar terbuka --}}
            <div class="flex items-center gap-2 overflow-hidden">
                {{-- Wrapper supaya ukuran tidak geser saat transisi --}}
                <div class="flex items-center gap-2 transition-all duration-300 ease-out"
                    :class="sidebarOpen ? 'opacity-100 max-w-[200px]' : 'opacity-0 max-w-0'">

                    {{-- LOGO --}}
                    <div class="h-9 w-9 rounded-xl
                                bg-slate-200 dark:bg-slate-900/70
                                flex items-center justify-center overflow-hidden
                                transition-all duration-300 ease-out">
                        <img src="{{ asset('assets/images/logo-smpn4-tangsel.png') }}"
                            class="h-8 w-8 object-contain"
                            alt="Logo">
                    </div>

                    {{-- TEKS NAMA --}}
                    <p class="text-sm font-semibold
                            text-slate-800 dark:text-slate-50
                            leading-tight whitespace-nowrap">
                        SPK Guru
                    </p>
                </div>
            </div>

            {{-- Toggle button (tetap di header sidebar) --}}
            <button
                @click="toggleSidebar()
                "
                class="flex items-center justify-center h-8 w-8 rounded-full border
                    border-gray-300 bg-white text-slate-600
                    hover:bg-gray-100 hover:text-slate-900
                    dark:border-slate-700 dark:bg-slate-900/80 dark:text-slate-300
                    dark:hover:text-white dark:hover:border-indigo-400
                    transition-colors duration-200"
            >
                {{-- arrow kiri saat OPEN (nutup) --}}
                <svg x-show="sidebarOpen" x-cloak xmlns="http://www.w3.org/2000/svg"
                    class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M15 19l-7-7 7-7" />
                </svg>
                {{-- arrow kanan saat CLOSED (buka) --}}
                <svg x-show="!sidebarOpen" x-cloak xmlns="http://www.w3.org/2000/svg"
                    class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M9 5l7 7-7 7" />
                </svg>
            </button>
        </div>
        @php
            $isProfilePage = request()->routeIs('profile.edit');
        @endphp

        {{-- INFO USER / SUPER ADMIN --}}
        @auth
        @php
            $isAdmin = auth()->user()->role === 'admin';
        @endphp
            <div class="px-3 pb-3">
                <a href="{{ $isAdmin ? '' : route('profile.edit', ['role' => auth()->user()->role]) }}"
                class="{{ $isAdmin ? 'pointer-events-none' : '' }} flex items-center justify-start relative overflow-hidden
                        transition-all duration-300 ease-out
                        hover:bg-gray-100 dark:hover:bg-[#171c3e]
                        {{ $isProfilePage ? 'bg-indigo-50 dark:bg-indigo-900/30' : '' }}"
                :class="sidebarOpen
                        ? 'gap-3 px-4 py-3 rounded-3xl'
                        : 'gap-0 px-0 py-3 rounded-3xl'">

                    {{-- AVATAR --}}
                    <img 
                        src="{{ asset('assets/images/logo-avatar.avif') }}"
                        alt="Avatar"
                        class="rounded-full object-cover border flex-shrink-0 transition-all duration-300 ease-out"
                        :class="sidebarOpen
                                ? 'h-10 w-10 border-gray-300 dark:border-slate-600'
                                : 'h-12 w-12 border-gray-300 dark:border-slate-700'"
                        :style="sidebarOpen
                                ? 'transform: translateX(0);'
                                : 'transform: translateX(0.25rem);'"
                    >

                    {{-- NAMA + ROLE --}}
                    <div
                        class="min-w-0 truncate transition-all duration-200 ease-out"
                        :class="sidebarOpen
                                ? 'opacity-100 max-w-[160px]'
                                : 'opacity-0 max-w-0'">
                        
                        <p class="text-sm font-semibold truncate
                                {{ $isProfilePage 
                                        ? 'text-indigo-700 dark:text-indigo-200' 
                                        : 'text-slate-800 dark:text-slate-50' }}">
                            {{ Auth::user()->name ?? 'Super Admin' }}
                        </p>

                        <p class="text-xs capitalize truncate
                                {{ $isProfilePage 
                                        ? 'text-indigo-600 dark:text-indigo-300' 
                                        : 'text-slate-500 dark:text-slate-300' }}">
                            {{ auth()->user()->role ?? 'Admin' }}
                        </p>
                    </div>
                </a>
            </div>
        @endauth

        @php
            $role = auth()->user()->role ?? null;

            $dashboardRoute = match ($role) {
                'admin' => route('admin.dashboard'),
                'siswa' => route('siswa.dashboard'),
                'guru' => route('guru.dashboard'),
                'kepsek' => route('kepsek.dashboard'),
                default => route('dashboard'),
            };

            $dashboardActive = match ($role) {
                'admin' => request()->routeIs('admin.dashboard'),
                'siswa' => request()->routeIs('siswa.dashboard'),
                'guru' => request()->routeIs('guru.dashboard'),
                'kepsek' => request()->routeIs('kepsek.dashboard'),
                default => request()->routeIs('dashboard'),
            };

            $isAdmin = $role === 'admin';

            $baseItem = 'group flex items-center px-3 py-2 rounded-xl transition-colors duration-150';

            // mode terang + gelap
            $inactive = 'text-slate-700 hover:bg-gray-100 hover:text-slate-900
                        dark:text-slate-300 dark:hover:bg-slate-800/80 dark:hover:text-white';

            $active   = 'bg-indigo-600 text-white
                        dark:bg-[#1F235A] dark:text-slate-50';
        @endphp


        {{-- MENU LIST --}}
        <nav class="mt-2 px-2 space-y-1 text-sm">
            
            {{-- DASHBOARD --}}
            <a href="{{ $dashboardRoute }}"
            class="{{ $baseItem }} {{ $dashboardActive ? $active : $inactive }} justify-start relative overflow-hidden
                    transition-all duration-300 ease-out"
            :class="sidebarOpen ? 'gap-3' : 'gap-0'">

                {{-- ICON --}}
                <svg class="h-5 w-5 flex-shrink-0 transition-transform duration-300 ease-out"
                    xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor"
                    :style="sidebarOpen
                        ? 'transform: translateX(0);'
                        : 'transform: translateX(0.6rem);'">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6" />
                </svg>

                {{-- TEKS --}}
                <span
                    class="truncate overflow-hidden transition-all duration-200 ease-out"
                    :class="sidebarOpen
                        ? 'opacity-100 max-w-[160px]'
                        : 'opacity-0 max-w-0'">
                    Beranda
                </span>
            </a>

            {{-- MENU GURU --}}
            @if ($role === 'guru')
                {{-- Penilaian Saya --}}
                <a href="{{ route('guru.penilaian') }}"
                    class="{{ $baseItem }} {{ request()->routeIs('guru.penilaian') ? $active : $inactive }}
                        justify-start relative overflow-hidden
                        transition-all duration-300 ease-out"
                    :class="sidebarOpen ? 'gap-3' : 'gap-0'">

                    {{-- ICON: list/form --}}
                    <svg class="h-5 w-5 flex-shrink-0 transition-transform duration-300 ease-out"
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        :style="sidebarOpen
                            ? 'transform: translateX(0);'
                            : 'transform: translateX(0.6rem);'">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"
                            d="M9 5h10M9 9h10M9 13h10M5 5h.01M5 9h.01M5 13h.01M5 17h.01M9 17h10"/>
                    </svg>

                    <span
                        class="truncate overflow-hidden transition-all duration-200 ease-out"
                        :class="sidebarOpen
                            ? 'opacity-100 max-w-[160px]'
                            : 'opacity-0 max-w-0'">
                        Penilaian Saya
                    </span>
                </a>
            
            @elseif ($role === 'siswa')
                {{-- Penilaian Guru --}}
                <a href="{{ route('siswa.penilaian.index') }}"
                    class="{{ $baseItem }} {{ request()->routeIs('siswa.penilaian.index') ? $active : $inactive }}
                        justify-start relative overflow-hidden
                        transition-all duration-300 ease-out"
                    :class="sidebarOpen ? 'gap-3' : 'gap-0'">

                    {{-- ICON: list/form --}}
                    <svg class="h-5 w-5 flex-shrink-0 transition-transform duration-300 ease-out"
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        :style="sidebarOpen
                            ? 'transform: translateX(0);'
                            : 'transform: translateX(0.6rem);'">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"
                            d="M9 5h10M9 9h10M9 13h10M5 5h.01M5 9h.01M5 13h.01M5 17h.01M9 17h10"/>
                    </svg>

                    <span
                        class="truncate overflow-hidden transition-all duration-200 ease-out"
                        :class="sidebarOpen
                            ? 'opacity-100 max-w-[160px]'
                            : 'opacity-0 max-w-0'">
                        Penilaian Guru
                    </span>
                </a>

                {{-- Riwayat Penilaian --}}
                <a href="{{ route('siswa.penilaian.riwayat') }}"
                    class="{{ $baseItem }} {{ request()->routeIs('siswa.penilaian.riwayat') ? $active : $inactive }}
                        justify-start relative overflow-hidden
                        transition-all duration-300 ease-out"
                    :class="sidebarOpen ? 'gap-3' : 'gap-0'">

                    {{-- ICON: clock/history --}}
                    <svg class="h-5 w-5 flex-shrink-0 transition-transform duration-300 ease-out"
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        :style="sidebarOpen
                            ? 'transform: translateX(0);'
                            : 'transform: translateX(0.6rem);'">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"
                            d="M12 8v4l2.5 1.5M12 4a8 8 0 100 16 8 8 0 000-16z" />
                    </svg>

                    <span
                        class="truncate overflow-hidden transition-all duration-200 ease-out"
                        :class="sidebarOpen
                            ? 'opacity-100 max-w-[160px]'
                            : 'opacity-0 max-w-0'">
                        Riwayat Penilaian
                    </span>
                </a>

            @elseif($isAdmin)
            {{-- Manajemen Admin --}}
                <a href="{{ route('admin.index') }}"
                    class="{{ $baseItem }} {{ request()->routeIs('admin.index') ? $active : $inactive }}
                        justify-start relative overflow-hidden
                        transition-all duration-300 ease-out"
                    :class="sidebarOpen ? 'gap-3' : 'gap-0'">

                    <svg class="h-5 w-5 flex-shrink-0 transition-transform duration-300 ease-out"
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        :style="sidebarOpen
                            ? 'transform: translateX(0);'
                            : 'transform: translateX(0.6rem);'">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"
                            d="M17 20v-2a4 4 0 00-3-3.87M9 14.13A4 4 0 006 18v2m6-14a3 3 0 11-6 0 3 3 0 016 0zm8 3a3 3 0 11-6 0 3 3 0 016 0zm-2 11v-2a4 4 0 00-2-3.46"/>
                    </svg>

                    <span
                        class="truncate overflow-hidden transition-all duration-200 ease-out"
                        :class="sidebarOpen
                            ? 'opacity-100 max-w-[160px]'
                            : 'opacity-0 max-w-0'">
                        Manajemen Admin
                    </span>
                </a>
                {{-- Manajemen Siswa --}}
                <a href="{{ route('admin.siswa.index') }}"
                    class="{{ $baseItem }} {{ request()->routeIs('admin.siswa.*') ? $active : $inactive }} justify-start relative overflow-hidden
                            transition-all duration-300 ease-out"
                    :class="sidebarOpen ? 'gap-3' : 'gap-0'">

                    <svg class="h-5 w-5 flex-shrink-0 transition-transform duration-300 ease-out"
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        :style="sidebarOpen
                            ? 'transform: translateX(0);'
                            : 'transform: translateX(0.6rem);'">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"
                            d="M5 20a4 4 0 017-2.65A4 4 0 0119 20M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>

                    <span
                        class="truncate overflow-hidden transition-all duration-200 ease-out"
                        :class="sidebarOpen
                            ? 'opacity-100 max-w-[160px]'
                            : 'opacity-0 max-w-0'">
                        Manajemen Siswa
                    </span>
                </a>

                {{-- Manajemen Guru --}}
                <a href="{{ route('admin.guru.index') }}"
                    class="{{ $baseItem }} {{ request()->routeIs('admin.guru.*') ? $active : $inactive }} justify-start relative overflow-hidden
                            transition-all duration-300 ease-out"
                    :class="sidebarOpen ? 'gap-3' : 'gap-0'">

                    <svg class="h-5 w-5 flex-shrink-0 transition-transform duration-300 ease-out"
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        :style="sidebarOpen
                            ? 'transform: translateX(0);'
                            : 'transform: translateX(0.6rem);'">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"
                            d="M4 6h16M4 10h16M6 14h12M8 18h8" />
                    </svg>

                    <span
                        class="truncate overflow-hidden transition-all duration-200 ease-out"
                        :class="sidebarOpen
                            ? 'opacity-100 max-w-[160px]'
                            : 'opacity-0 max-w-0'">
                        Manajemen Guru
                    </span>
                </a>

                {{-- Periode & Kuesioner --}}
                <a href="{{ route('admin.periode.index') }}"
                class="{{ $baseItem }} {{ request()->routeIs('admin.periode.*') ? $active : $inactive }} justify-start relative overflow-hidden
                        transition-all duration-300 ease-out"
                :class="sidebarOpen ? 'gap-3' : 'gap-0'">

                    <svg class="h-5 w-5 flex-shrink-0 transition-transform duration-300 ease-out"
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        :style="sidebarOpen
                            ? 'transform: translateX(0);'
                            : 'transform: translateX(0.6rem);'">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"
                            d="M8 7h8M8 11h5M5 5h14v14H5z" />
                    </svg>

                    <span
                        class="truncate overflow-hidden transition-all duration-200 ease-out"
                        :class="sidebarOpen
                            ? 'opacity-100 max-w-[160px]'
                            : 'opacity-0 max-w-0'">
                        Periode & Kuesioner
                    </span>
                </a>

                {{-- Laporan & Rekap --}}
                <a href="{{ route('admin.laporan.kuesioner.index') }}"
                class="{{ $baseItem }} {{ request()->routeIs('admin.laporan.*') ? $active : $inactive }} justify-start relative overflow-hidden
                        transition-all duration-300 ease-out"
                :class="sidebarOpen ? 'gap-3' : 'gap-0'">

                    <svg class="h-5 w-5 flex-shrink-0 transition-transform duration-300 ease-out"
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        :style="sidebarOpen
                            ? 'transform: translateX(0);'
                            : 'transform: translateX(0.6rem);'">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"
                            d="M4 19h16M7 16V8m5 8V5m5 11v-6" />
                    </svg>

                    <span
                        class="truncate overflow-hidden transition-all duration-200 ease-out"
                        :class="sidebarOpen
                            ? 'opacity-100 max-w-[160px]'
                            : 'opacity-0 max-w-0'">
                        Laporan & Rekap
                    </span>
                </a>
            @endif
        </nav>

        {{-- BOTTOM: hanya LOG OUT, sejajar dengan menu --}}
        <div class="absolute bottom-0 left-0 right-0 border-t border-slate-800">
            {{-- TOGGLE MODE GELAP / TERANG --}}
            <div class="mt-3 px-2">
                <button type="button"
                @click="toggleTheme()"
                class="{{ $baseItem }} text-xs justify-start relative overflow-hidden
                    transition-all duration-300 ease-out w-full
                    text-slate-700 hover:bg-gray-100 hover:text-slate-900   {{-- terang --}}
                    dark:text-slate-300 dark:hover:bg-slate-800/80 dark:hover:text-white"
                :class="sidebarOpen ? 'gap-3' : 'gap-0'">

                {{-- ICON: sun / moon --}}
                <span class="flex items-center">
                    {{-- Sun (mode terang) --}}
                    <template x-if="!isDark">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-4 w-4 flex-shrink-0 transition-transform duration-300 ease-out"
                            :style="sidebarOpen
                                ? 'transform: translateX(0);'
                                : 'transform: translateX(0.6rem);'"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"
                                d="M12 4V2m0 20v-2m8-8h2M2 12h2m13.657-6.343l1.414-1.414M4.93 19.071l1.414-1.414m0-11.314L4.93 4.929m14.142 14.142l-1.414-1.414M12 8a4 4 0 100 8 4 4 0 000-8z" />
                        </svg>
                    </template>

                    {{-- Moon (mode gelap) --}}
                    <template x-if="isDark">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-4 w-4 flex-shrink-0 transition-transform duration-300 ease-out"
                            :style="sidebarOpen
                                ? 'transform: translateX(0);'
                                : 'transform: translateX(0.6rem);'"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"
                                d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z" />
                        </svg>
                    </template>
                </span>

                {{-- TEKS (muncul hanya saat sidebar open) --}}
                <span
                    class="truncate overflow-hidden transition-all duration-200 ease-out"
                    :class="sidebarOpen
                        ? 'opacity-100 max-w-[160px]'
                        : 'opacity-0 max-w-0'"
                    x-text="isDark ? 'Mode Terang' : 'Mode Gelap'">
                </span>
            </button>

            </div>

            <div class="px-2 py-2">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                        class="{{ $baseItem }} text-xs text-red-400 hover:bg-red-900/30 hover:text-red-700 w-full
                            justify-start relative overflow-hidden transition-all duration-300 ease-out dark:hover:text-red-400"
                        :class="sidebarOpen ? 'gap-3' : 'gap-0'">

                        {{-- ICON --}}
                        <svg class="h-4 w-4 flex-shrink-0 transition-transform duration-300 ease-out"
                            xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor"
                            :style="sidebarOpen
                                ? 'transform: translateX(0);'
                                : 'transform: translateX(0.6rem);'">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"
                                d="M15 12H4m0 0l4-4m-4 4l4 4m3-10h6a1 1 0 011 1v10a1 1 0 01-1 1h-6" />
                        </svg>

                        {{-- TEKS --}}
                        <span
                            class="truncate overflow-hidden transition-all duration-200 ease-out"
                            :class="sidebarOpen
                                ? 'opacity-100 max-w-[160px]'
                                : 'opacity-0 max-w-0'">
                            Log Out
                        </span>

                    </button>

                </form>
            </div>
        </div>

    </aside>

    {{-- KONTEN UTAMA --}}
    <div class="flex-1 flex flex-col transition-all duration-300 ease-out"
     :class="sidebarOpen ? 'lg:ml-64' : 'lg:ml-20'">
    
        {{-- TOMBOL MOBILE UNTUK BUKA SIDEBAR --}}
        <div
            class="lg:hidden p-3 fixed top-0 left-0 z-20 transition-all duration-200"
            x-show="showMobileMenuButton && !sidebarOpen"
            x-transition.opacity.duration.150ms
            x-transition.duration.150ms
        >
            <button
                @click="toggleSidebar()"
                class="inline-flex items-center gap-2 px-3 py-2 rounded-full border
                        border-gray-300 bg-white text-slate-700
                        hover:bg-gray-100 hover:text-slate-900
                        dark:border-slate-700 dark:bg-slate-900/80 dark:text-slate-200
                        dark:hover:bg-slate-800"
            >
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"
                        d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <span class="text-xs font-medium">Menu</span>
            </button>
        </div>

        <main class="min-h-screen">
            {{ $slot ?? '' }}
        </main>
    </div>
</div>
