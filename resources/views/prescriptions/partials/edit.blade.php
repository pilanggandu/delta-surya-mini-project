<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold">
                Kelola Resep: {{ $encounter->patient->name }}
            </h2>

            @if ($prescription && !$prescription->isLocked())
                <form method="POST" action="{{ route('doctor.prescriptions.cancel', $encounter) }}"
                    onsubmit="return confirm('Yakin ingin membatalkan resep ini?')">
                    @csrf
                    @method('PUT')

                    <button class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">
                        Batalkan Resep
                    </button>
                </form>
            @else
                <span class="text-sm text-gray-500 italic">
                    Resep sudah dikunci dan tidak dapat dibatalkan
                </span>
            @endif
        </div>
    </x-slot>


    <form method="POST" action="{{ route('doctor.prescriptions.upsert', $encounter) }}">
        @csrf
        @method('PUT')

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mt-12">
            <div class="bg-white p-6 shadow rounded">
                <div class="font-medium mb-3">Tambah Obat</div>

                <div class="grid grid-cols-12 gap-3">
                    <select id="med" class="col-span-4 border-gray-300 rounded p-2">
                        <option value="">Pilih Obat</option>
                        @foreach ($medicines as $m)
                            <option value="{{ $m['id'] }}" data-name="{{ $m['name'] }}">
                                {{ $m['name'] }}
                            </option>
                        @endforeach
                    </select>

                    <input id="qty" placeholder="Qty" class="col-span-2 border-gray-300 rounded p-2">
                    <input id="dose" placeholder="Dosis" class="col-span-2 border-gray-300 rounded p-2">
                    <input id="frequency" placeholder="Frek" class="col-span-2 border-gray-300 rounded p-2">
                    <input id="duration" placeholder="Hari" class="col-span-1 border-gray-300 rounded p-2">

                    <button type="button" onclick="addLine()"
                        class="col-span-1 bg-indigo-600 hover:bg-indigo-700 text-white rounded px-3">
                        +
                    </button>
                </div>
            </div>
            <div class="bg-white shadow rounded">
                <table class="w-full text-sm" id="lines">
                    <tr class="bg-gray-100 text-gray-700">
                        <th class="p-3 text-left">Obat</th>
                        <th class="p-3">Qty</th>
                        <th class="p-3">Dosis</th>
                        <th class="p-3">Frek</th>
                        <th class="p-3">Hari</th>
                        <th class="p-3"></th>
                    </tr>

                    @foreach ($prescription->lines as $i => $l)
                        <tr class="border-t hover:bg-gray-50">
                            <td class="p-3">
                                {{ $l->medicine_name }}
                                <input type="hidden" name="lines[{{ $i }}][medicine_id]"
                                    value="{{ $l->medicine_id }}">
                                <input type="hidden" name="lines[{{ $i }}][medicine_name]"
                                    value="{{ $l->medicine_name }}">
                            </td>
                            <td class="p-3"><input name="lines[{{ $i }}][qty]"
                                    value="{{ $l->qty }}" class="w-20 border p-1 rounded"></td>
                            <td class="p-3"><input name="lines[{{ $i }}][dose]"
                                    value="{{ $l->dose }}" class="border p-1 rounded"></td>
                            <td class="p-3"><input name="lines[{{ $i }}][frequency]"
                                    value="{{ $l->frequency }}" class="border p-1 rounded"></td>
                            <td class="p-3"><input name="lines[{{ $i }}][duration_days]"
                                    value="{{ $l->duration_days }}" class="w-20 border p-1 rounded"></td>
                            <td class="p-3">
                                <button type="button" onclick="removeRow(this)"
                                    class="text-red-600 hover:text-red-800 text-sm">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @endforeach

                </table>
            </div>

            <div class="flex justify-between items-center mt-6">
                <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded">
                    Simpan Resep
                </button>

                <a href="{{ route('doctor.encounters.show', $encounter) }}" class="text-gray-600 hover:underline">
                    Kembali ke Pemeriksaan
                </a>
            </div>

        </div>
    </form>

    <script>
        let index = {{ $prescription->lines->count() }};

        function addLine() {
            const medEl = document.getElementById('med');
            const id = medEl.value;

            if (!id) {
                alert('Pilih obat terlebih dahulu');
                return;
            }

            const name = medEl.options[medEl.selectedIndex].dataset.name;

            // ambil input
            const qtyEl = document.getElementById('qty');
            const doseEl = document.getElementById('dose');
            const freqEl = document.getElementById('frequency');
            const daysEl = document.getElementById('duration');

            const qty = qtyEl.value;
            const dose = doseEl.value;
            const freq = freqEl.value;
            const days = daysEl.value;

            // validasi duplicate
            if (document.querySelector(`input[value="${id}"]`)) {
                alert('Obat ini sudah ada di resep');
                return;
            }

            // validasi wajib
            if (!qty || isNaN(qty) || qty <= 0) {
                alert('Qty harus diisi dan lebih dari 0');
                return;
            }

            if (!dose) {
                alert('Dosis wajib diisi');
                return;
            }

            const tr = document.createElement('tr');
            tr.className = 'border-t hover:bg-gray-50';
            tr.innerHTML = `
                <td class="p-3">${name}
                <input type="hidden" name="lines[${index}][medicine_id]" value="${id}">
                <input type="hidden" name="lines[${index}][medicine_name]" value="${name}">
                </td>
                <td class="p-3"><input name="lines[${index}][qty]" value="${qty}" class="w-20 border p-1 rounded"></td>
                <td class="p-3"><input name="lines[${index}][dose]" value="${dose}" class="border p-1 rounded"></td>
                <td class="p-3"><input name="lines[${index}][frequency]" value="${freq}" class="border p-1 rounded"></td>
                <td class="p-3"><input name="lines[${index}][duration_days]" value="${days}" class="w-20 border p-1 rounded"></td>
                <td class="p-3">
                <button type="button" onclick="removeRow(this)" class="text-red-600 text-sm">
                Hapus
                </button>
                </td>
            `;
            document.getElementById('lines').appendChild(tr);
            index++;

            // reset input
            qtyEl.value = '';
            doseEl.value = '';
            freqEl.value = '';
            daysEl.value = '';
        }


        function removeRow(btn) {
            btn.closest('tr').remove();
        }
    </script>

</x-app-layout>
