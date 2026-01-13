<!doctype html>
<html lang="id" class="h-full bg-slate-50">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'RS Delta Surya' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="h-full antialiased text-slate-800">
    <div class="min-h-screen flex">
        <aside class="hidden lg:flex flex-1 bg-emerald-600 text-white">
            <div class="max-w-md m-auto px-10">
                <div class="text-sm font-semibold">RS Delta Surya</div>
                <div class="text-xs text-white/80 mt-1">Aplikasi Peresepan Obat</div>

                <h2 class="text-2xl font-semibold mt-8">Selamat datang</h2>
                <p class="text-sm text-white/80 mt-2 leading-relaxed">
                    Login untuk mengakses dashboard dokter atau apotek.
                </p>
            </div>
        </aside>

        <main class="flex-1 flex items-center justify-center px-4 sm:px-6 lg:px-8">
            <div class="w-full max-w-md">
                {{ $slot }}
            </div>
        </main>
    </div>
</body>

</html>
