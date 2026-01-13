<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pemeriksaan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 rounded-lg bg-green-50 p-4 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-4 flex items-center justify-between">
                <div class="text-sm text-gray-600">
                    Daftar pemeriksaan milik Anda
                </div>

                <a href="{{ route('doctor.encounters.create') }}">
                    <x-primary-button>
                        + Pemeriksaan
                    </x-primary-button>
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-left text-sm">
                            <thead class="border-b text-gray-600">
                                <tr>
                                    <th class="py-2 pr-4">Waktu</th>
                                    <th class="py-2 pr-4">Pasien</th>
                                    <th class="py-2 pr-4">Status</th>
                                    <th class="py-2 pr-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($encounters as $e)
                                    <tr class="border-b">
                                        <td class="py-3 pr-4">
                                            {{ optional($e->encountered_at)->format('d F Y H:i') }}
                                        </td>
                                        <td class="py-3 pr-4">
                                            {{ $e->patient?->name ?? $e->patient_id }}
                                        </td>
                                        <td class="py-3 pr-4">
                                            @if (!$e->prescription)
                                                <span
                                                    class="inline-flex px-2 py-1 text-xs rounded bg-gray-100 text-gray-600">
                                                    Pemeriksaan
                                                </span>
                                            @elseif($e->prescription->status === 'created')
                                                <span
                                                    class="inline-flex px-2 py-1 text-xs rounded bg-yellow-100 text-yellow-800">
                                                    Menunggu Apotek
                                                </span>
                                            @elseif($e->prescription->status === 'served')
                                                <span
                                                    class="inline-flex px-2 py-1 text-xs rounded bg-green-100 text-green-800">
                                                    Diproses Apotek
                                                </span>
                                            @elseif($e->prescription->status === 'cancelled')
                                                <span
                                                    class="inline-flex px-2 py-1 text-xs rounded bg-red-100 text-red-800">
                                                    Dibatalkan
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-3 pr-4 flex justify-end">
                                            <div class="flex gap-2">

                                                @if (!$e->prescription || !$e->prescription->isLocked())
                                                    <a href="{{ route('doctor.encounters.edit', $e) }}"
                                                        class="inline-flex items-center px-3 py-1.5 text-sm
                                                            bg-indigo-600 text-white rounded-md
                                                            hover:bg-indigo-700 transition">
                                                        Edit
                                                    </a>
                                                @else
                                                    <span
                                                        class="inline-flex items-center px-3 py-1.5 text-sm
                                                            bg-gray-300 text-gray-600 rounded-md cursor-not-allowed">
                                                        Edit
                                                    </span>
                                                @endif

                                                <a href="{{ route('doctor.encounters.show', $e) }}"
                                                    class="inline-flex items-center px-3 py-1.5 text-sm
                                                        bg-gray-600 text-white rounded-md
                                                        hover:bg-gray-700 transition">
                                                    Detail
                                                </a>

                                            </div>
                                        </td>

                                    </tr>
                                @empty
                                    <tr>
                                        <td class="py-3 text-center text-gray-500" colspan="3">Belum ada pemeriksaan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $encounters->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
