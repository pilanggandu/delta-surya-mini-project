<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Dashboard Apotek</h2>
        <p class="text-sm text-gray-500 mt-1">
            Ringkasan aktivitas resep hari ini.
        </p>
    </x-slot>

    <div class="max-w-7xl mx-auto py-10 grid grid-cols-3 gap-6 sm:px-6 lg:px-8">
        <div class="bg-white p-6 shadow rounded">
            <div class="text-gray-500 text-sm">Resep Hari Ini</div>
            <div class="text-3xl font-bold mt-1">{{ $today }}</div>
            <p class="text-xs text-gray-400 mt-2">
                Total resep yang masuk hari ini.
            </p>
        </div>

        <div class="bg-white p-6 shadow rounded">
            <div class="text-gray-500 text-sm">Menunggu Diproses</div>
            <div class="text-3xl font-bold text-yellow-600 mt-1">{{ $waiting }}</div>
            <p class="text-xs text-gray-400 mt-2">
                Resep yang masih dalam antrian pelayanan.
            </p>
        </div>

        <div class="bg-white p-6 shadow rounded">
            <div class="text-gray-500 text-sm">Sudah Diproses</div>
            <div class="text-3xl font-bold text-green-600 mt-1">{{ $served }}</div>
            <p class="text-xs text-gray-400 mt-2">
                Resep yang sudah selesai diproses.
            </p>
        </div>

    </div>
</x-app-layout>
