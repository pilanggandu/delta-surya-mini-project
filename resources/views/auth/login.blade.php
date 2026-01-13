<x-guest-layout>
    @env('local')
        <div class="mb-6">
            <div class="rounded-xl border border-slate-200 bg-white p-4">
                <div class="text-xs font-semibold text-slate-700">Akun dummy</div>
                <div class="mt-1 text-[11px] text-slate-500">
                    Bisa dipakai untuk testing. Jalankan <span class="font-mono">php artisan db:seed</span>.
                </div>

                <div class="mt-2 space-y-1">
                    <div class="grid grid-cols-[72px_1fr] items-center gap-2 min-w-0">
                        <span class="text-[11px] text-slate-500">Email</span>
                        <span class="font-mono text-[11px] font-medium truncate">
                            doctor@example.com (Akun Dokter)
                        </span>
                    </div>
                    <div class="grid grid-cols-[72px_1fr] items-center gap-2 min-w-0">
                        <span class="text-[11px] text-slate-500">Password</span>
                        <span class="font-mono text-[11px] font-medium truncate">
                            password
                        </span>
                    </div>
                </div>
                <div class="mt-2 space-y-1">
                    <div class="grid grid-cols-[72px_1fr] items-center gap-2 min-w-0">
                        <span class="text-[11px] text-slate-500">Email</span>
                        <span class="font-mono text-[11px] font-medium truncate">
                            pharmacist@example.com (Akun Apoteker)
                        </span>
                    </div>
                    <div class="grid grid-cols-[72px_1fr] items-center gap-2 min-w-0">
                        <span class="text-[11px] text-slate-500">Password</span>
                        <span class="font-mono text-[11px] font-medium truncate">
                            password
                        </span>
                    </div>
                </div>
            </div>
        </div>
    @endenv

    <div class="mb-6 text-center">
        <h1 class="text-xl font-semibold text-slate-900">Masuk</h1>
        <p class="mt-1 text-sm text-slate-500">
            Silakan login untuk melanjutkan.
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')"
                required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required
                autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox"
                    class="rounded border-gray-300 text-emerald-600 shadow-sm focus:ring-emerald-500" name="remember">
                <span class="ms-2 text-xs text-gray-600">Ingat saya</span>
            </label>

            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="text-xs text-gray-600 hover:text-gray-900 underline">
                    Buat akun
                </a>
            @endif
        </div>

        <div class="pt-2">
            <x-primary-button class="w-full justify-center">
                Masuk
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
