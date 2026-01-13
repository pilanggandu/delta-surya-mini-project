<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Dashboard</h2>
        <p class="text-sm text-gray-500 mt-1">
            Ringkasan aktivitas hari ini.
        </p>
    </x-slot>

    <div class="max-w-7xl mx-auto py-10 grid grid-cols-3 gap-6 sm:px-6 lg:px-8">

        <div class="bg-white p-6 shadow rounded">
            <div class="text-gray-500 text-sm">Pemeriksaan Hari Ini</div>
            <div class="text-3xl font-bold mt-1">{{ $todayEncounters }}</div>
            <p class="text-xs text-gray-400 mt-2">
                Total pasien yang sudah diperiksa hari ini.
            </p>
        </div>

        <div class="bg-white p-6 shadow rounded">
            <div class="text-gray-500 text-sm">Menunggu Apotek</div>
            <div class="text-3xl font-bold text-yellow-600 mt-1">
                {{ $waitingPharmacy }}
            </div>
            <p class="text-xs text-gray-400 mt-2">
                Resep sudah dibuat, tinggal diproses oleh apotek.
            </p>
        </div>

        <div class="bg-white p-6 shadow rounded">
            <div class="text-gray-500 text-sm">Sudah Dibayar</div>
            <div class="text-3xl font-bold text-green-600 mt-1">
                {{ $served }}
            </div>
            <p class="text-xs text-gray-400 mt-2">
                Sudah selesai sampai obat diserahkan ke pasien.
            </p>
        </div>

    </div>
</x-app-layout>
