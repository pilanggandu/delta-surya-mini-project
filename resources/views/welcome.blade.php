@php
    $user = Auth::user();
    $dashboardRoute = null;

    if ($user?->role === 'doctor') {
        $dashboardRoute = route('doctor.dashboard');
    } elseif ($user?->role === 'pharmacist') {
        $dashboardRoute = route('pharmacy.dashboard');
    }
@endphp

<!doctype html>
<html lang="id" class="h-full bg-slate-50">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rumah Sakit Delta Surya</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="h-full antialiased text-slate-800">
    <div class="min-h-screen flex flex-col">
        <header class="border-b border-slate-200 bg-white">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <div>
                    <div class="text-sm font-semibold text-slate-900">Rumah Sakit Delta Surya</div>
                    <div class="text-xs text-slate-500">Aplikasi Peresepan Obat</div>
                </div>

                <div class="flex items-center gap-2 text-sm">
                    @auth
                        <a href="{{ $dashboardRoute }}"
                            class="inline-flex items-center rounded-md bg-emerald-600 px-3 py-1.5 text-white hover:bg-emerald-700">
                            Dashboard
                        </a>
                    @else
                        @if (Route::has('login'))
                            <a href="{{ route('login') }}"
                                class="inline-flex items-center rounded-md border bg-emerald-600 px-3 py-1.5 text-white hover:bg-emerald-700">
                                Masuk
                            </a>
                        @endif

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                                class="inline-flex items-center rounded-md bg-emerald-600 px-3 py-1.5 text-white hover:bg-emerald-700">
                                Daftar
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        </header>

        <main class="flex-1">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
                <h1 class="text-2xl font-bold text-slate-900">Aplikasi Peresepan Obat</h1>
                <p class="mt-2 text-sm text-slate-600">
                    Ringkasan aktivitas hari ini untuk memantau pemeriksaan dan pembuatan resep.
                </p>

                <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="rounded-xl border border-slate-200 bg-white p-5">
                        <div class="text-sm text-slate-500">Pemeriksaan hari ini</div>
                        <div class="mt-1 text-3xl font-bold">{{ $todayEncounters }}</div>
                        <div class="mt-1 text-xs text-slate-500">Total pemeriksaan yang tercatat hari ini.</div>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-white p-5">
                        <div class="text-sm text-slate-500">Resep hari ini</div>
                        <div class="mt-1 text-3xl font-bold">{{ $todayPrescriptions }}</div>
                        <div class="mt-1 text-xs text-slate-500">Total resep yang dibuat hari ini.</div>
                    </div>
                </div>
            </div>
        </main>

        <footer class="border-t border-slate-200 bg-white">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-4 text-xs text-slate-500">
                &copy; {{ date('Y') }} Rumah Sakit Delta Surya · Laravel + Breeze · TailwindCSS · Vite
            </div>
        </footer>
    </div>
</body>

</html>
