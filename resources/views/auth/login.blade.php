<x-guest-layout title="Login">

    <div class="w-full max-w-md mx-auto space-y-6">

        {{-- LOGO + TITLE --}}
        <div class="text-center flex flex-col items-center gap-2">
            {{-- Logo (ganti src sesuai logo kamu) --}}
            <x-application-logo class="w-20 h-20 fill-current text-gray-500" />

            <h1 class="text-xl font-bold text-gray-800 dark:text-gray-100 tracking-wide">
                LOGIN
            </h1>

            <p class="text-xs text-gray-500 dark:text-gray-400">
                Masuk ke akun Anda untuk melanjutkan
            </p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}"
              class="px-6 space-y-5">
            @csrf

            <!-- Username -->
            <div>
                <x-input-label for="login_id" :value="__('Username')" />
                <x-text-input id="login_id" class="block mt-1 w-full"
                              type="text"
                              name="login_id"
                              :value="old('login_id')"
                              required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('login_id')" class="mt-2" />
            </div>

            <!-- Password -->
            <div>
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" class="block mt-1 w-full"
                              type="password"
                              name="password"
                              required autocomplete="current-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Remember Me -->
            <div class="flex items-center justify-between">
                <label for="remember_me" class="inline-flex items-center gap-2">
                    <input id="remember_me" type="checkbox"
                           class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700
                                  text-indigo-600 shadow-sm focus:ring-indigo-500
                                  dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800"
                           name="remember">
                    <span class="text-sm text-gray-600 dark:text-gray-400">
                        Ingat saya
                    </span>
                </label>
            </div>

            <div class="pt-2">
                <x-primary-button class="w-full justify-center py-2.5 text-sm font-semibold">
                    {{ __('Log in') }}
                </x-primary-button>
            </div>
        </form>

        <p class="text-center text-xs text-gray-500 dark:text-gray-400">
            © {{ date('Y') }} Sistem Akademik — All rights reserved
        </p>

    </div>

</x-guest-layout>
