<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">
            Resep Masuk
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-12 space-y-6">

        <div class="bg-white shadow rounded">
            <table class="w-full text-sm">
                <tr class="bg-gray-100 text-gray-700">
                    <th class="p-3 text-left">Waktu</th>
                    <th class="p-3 text-left">Pasien</th>
                    <th class="p-3 text-left">Dokter</th>
                    <th class="p-3">Status</th>
                    <th class="p-3 text-right">#</th>
                </tr>

                @foreach ($prescriptions as $p)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="p-3">
                            {{ $p->encounter->encountered_at->format('d F Y H:i') }}
                        </td>
                        <td class="p-3">
                            {{ $p->patient->name }}
                        </td>
                        <td class="p-3">
                            {{ $p->doctor->name }}
                        </td>
                        <td class="p-3 text-center">
                            @if ($p->status === 'created')
                                <span class="px-2 py-1 text-xs rounded bg-yellow-100 text-yellow-800">
                                    Menunggu
                                </span>
                            @else
                                <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-800">
                                    Diproses
                                </span>
                            @endif
                        </td>
                        <td class="py-3 pr-4 flex justify-end">
                            <div class="flex gap-2">
                                @if ($p->status === 'created')
                                    <a href="{{ route('pharmacy.prescriptions.show', $p) }}"
                                        class="inline-flex items-center px-3 py-1.5 text-sm
                                        bg-indigo-600 text-white rounded-md
                                        hover:bg-indigo-700 transition">
                                        Proses
                                    </a>
                                @else
                                    <a href="{{ route('pharmacy.prescriptions.receipt', $p) }}" target="_blank"
                                        class="inline-flex items-center px-3 py-1.5 text-sm bg-gray-700 text-white rounded-md hover:bg-gray-800 transition">
                                        Cetak Ulang
                                    </a>
                                @endif
                            </div>
                        </td>

                    </tr>
                @endforeach

            </table>
        </div>

    </div>
    @if (session('open_receipt'))
        <script>
            window.open("{{ session('open_receipt') }}", "_blank");
        </script>
    @endif
</x-app-layout>
