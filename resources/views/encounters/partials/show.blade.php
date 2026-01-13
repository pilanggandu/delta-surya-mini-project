<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Berkas Pemeriksaan') }}
            </h2>
            <div class="flex items-center gap-2">
                @if (!$encounter->prescription || !$encounter->prescription->isLocked())
                    <a href="{{ route('doctor.encounters.edit', $encounter) }}">
                        <x-secondary-button>Edit</x-secondary-button>
                    </a>

                    <a href="{{ route('doctor.prescriptions.edit', $encounter) }}">
                        <x-primary-button>Kelola Resep</x-primary-button>
                    </a>
                @else
                    <span class="text-sm text-gray-500 italic">
                        Resep sudah diproses apoteker dan tidak bisa diubah
                    </span>
                @endif

            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="rounded-lg bg-green-50 p-4 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->has('prescription'))
                <div class="rounded-lg bg-red-50 p-4 text-red-800">
                    {{ $errors->first('prescription') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 space-y-2">
                    <div><span class="text-gray-500">Pasien:</span>
                        {{ $encounter->patient?->name ?? $encounter->patient_id }}</div>
                    <div><span class="text-gray-500">Waktu:</span>
                        {{ optional($encounter->encountered_at)->format('Y-m-d H:i') }}</div>
                    <div>
                        <div class="text-gray-500">Catatan:</div>
                        <div class="mt-1 whitespace-pre-line">{{ $encounter->notes }}</div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="font-medium mb-3">Tanda-tanda Vital</div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-sm">
                        <div>
                            <div class="text-gray-500">Tinggi</div>
                            <div class="font-medium">{{ $encounter->height }} cm</div>
                        </div>

                        <div>
                            <div class="text-gray-500">Berat</div>
                            <div class="font-medium">{{ $encounter->weight }} kg</div>
                        </div>

                        <div>
                            <div class="text-gray-500">Tekanan Darah</div>
                            <div class="font-medium">
                                {{ $encounter->systole }}/{{ $encounter->diastole }}
                            </div>
                        </div>

                        <div>
                            <div class="text-gray-500">Heart Rate</div>
                            <div class="font-medium">{{ $encounter->heart_rate }} bpm</div>
                        </div>

                        <div>
                            <div class="text-gray-500">Respiration Rate</div>
                            <div class="font-medium">{{ $encounter->respiration_rate }}</div>
                        </div>

                        <div>
                            <div class="text-gray-500">Suhu</div>
                            <div class="font-medium">{{ $encounter->temperature }} °C</div>
                        </div>

                        <div>
                            <div class="text-gray-500">SpO₂</div>
                            <div class="font-medium">{{ $encounter->spo2 }} %</div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="font-medium mb-3">Berkas (Opsional)</div>
                    <form method="POST" action="{{ route('doctor.encounter_attachments.store', $encounter) }}"
                        enctype="multipart/form-data" class="flex items-center gap-3">
                        @csrf
                        <input type="file" name="files[]" multiple
                            class="block w-full text-sm text-gray-700
                                      file:mr-4 file:rounded-md file:border-0
                                      file:bg-indigo-50 file:px-4 file:py-2 file:text-indigo-700
                                      hover:file:bg-indigo-100"
                            required>
                        <x-primary-button>Upload</x-primary-button>
                    </form>
                    <x-input-error class="mt-2" :messages="$errors->get('files')" />

                    <ul class="mt-4 space-y-2">
                        @forelse($encounter->attachments as $a)
                            <li class="flex items-center justify-between rounded-md border p-3">
                                <div class="text-sm">{{ $a->original_name }}</div>
                                <form method="POST" action="{{ route('doctor.encounter_attachments.destroy', $a) }}">
                                    @csrf
                                    @method('DELETE')
                                    <x-danger-button>Hapus</x-danger-button>
                                </form>
                            </li>
                        @empty
                            <li class="text-sm text-gray-500">Belum ada berkas.</li>
                        @endforelse
                    </ul>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="font-medium mb-3">Resep</div>
                    @if ($encounter->prescription)
                        <div class="text-sm text-gray-600 mb-2">
                            Status: <span class="font-semibold">{{ $encounter->prescription->status }}</span>
                        </div>

                        <ul class="space-y-2">
                            @foreach ($encounter->prescription->lines as $line)
                                <li class="rounded-md border p-3 text-sm">
                                    <div class="font-medium">
                                        {{ $line->medicine_name ?? $line->medicine_id }}
                                    </div>
                                    <div class="text-gray-600">
                                        Qty: {{ $line->qty }} · Dosis: {{ $line->dose }}
                                        @if ($line->frequency)
                                            · Frek: {{ $line->frequency }}
                                        @endif
                                        @if ($line->duration_days)
                                            · Durasi: {{ $line->duration_days }} hari
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="text-sm text-gray-500">Belum ada resep.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
