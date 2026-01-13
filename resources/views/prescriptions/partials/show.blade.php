<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">
            Proses Pembayaran Resep
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mt-12">
        <div class="bg-white shadow-sm rounded-lg p-6">
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div><span class="text-gray-500">Pasien:</span> {{ $prescription->patient->name }}</div>
                <div><span class="text-gray-500">Dokter:</span> {{ $prescription->doctor->name }}</div>
                <div><span class="text-gray-500">Waktu Pemeriksaan:</span>
                    {{ $prescription->encounter->encountered_at->format('Y-m-d H:i') }}
                </div>
                <div><span class="text-gray-500">Status:</span>
                    <span class="font-semibold">{{ $prescription->status }}</span>
                </div>
            </div>
        </div>
        <div class="bg-white shadow-sm rounded-lg overflow-hidden">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-4 py-3 text-left">Obat</th>
                        <th class="px-4 py-3 text-right">Qty</th>
                        <th class="px-4 py-3 text-right">Harga Satuan</th>
                        <th class="px-4 py-3 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rows as $r)
                        <tr class="border-b">
                            <td class="px-4 py-3">{{ $r['name'] }}</td>
                            <td class="px-4 py-3 text-right">{{ $r['qty'] }}</td>
                            <td class="px-4 py-3 text-right">Rp {{ number_format($r['price']) }}</td>
                            <td class="px-4 py-3 text-right font-medium">
                                Rp {{ number_format($r['total']) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="bg-gray-100">
                        <td colspan="3" class="px-4 py-3 text-right font-semibold">
                            TOTAL
                        </td>
                        <td class="px-4 py-3 text-right text-lg font-bold">
                            Rp {{ number_format($grandTotal) }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <form method="POST" action="{{ route('pharmacy.prescriptions.serve', $prescription) }}"
            class="flex justify-between items-center mt-6">
            @csrf
            @method('PUT')

            <a href="{{ route('pharmacy.prescriptions.index') }}" class="text-gray-600 hover:underline">
                Kembali
            </a>

            <button class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded">
                Bayar & Cetak Resi
            </button>

        </form>

    </div>
</x-app-layout>
