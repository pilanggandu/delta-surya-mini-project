<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Pemeriksaan
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if ($encounter->status === 'paid')
                <div class="mb-6 p-4 bg-red-100 text-red-700 rounded">
                    Pemeriksaan ini sudah diproses apoteker dan tidak bisa diubah.
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('doctor.encounters.update', $encounter) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div>
                            <x-input-label value="Pasien" />
                            <input type="text" class="mt-1 block w-full bg-gray-100 border-gray-300 rounded"
                                value="{{ $encounter->patient->medical_record_no }} - {{ $encounter->patient->name }}"
                                disabled>
                        </div>

                        <div>
                            <x-input-label for="encountered_at" value="Waktu Pemeriksaan" />
                            <x-text-input id="encountered_at" name="encountered_at" type="datetime-local"
                                class="mt-1 block w-full"
                                value="{{ old('encountered_at', $encounter->encountered_at->format('Y-m-d\TH:i')) }}"
                                required />
                            <x-input-error class="mt-2" :messages="$errors->get('encountered_at')" />
                        </div>

                        <div>
                            <x-input-label for="notes" value="Catatan Dokter" />
                            <textarea id="notes" name="notes" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('notes', $encounter->notes) }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('notes')" />
                        </div>

                        <div class="border-t pt-4">
                            <div class="font-medium text-gray-800">Tanda tanda vital</div>

                            <div class="mt-3 grid grid-cols-1 sm:grid-cols-2 gap-4">

                                <div>
                                    <x-input-label value="Tinggi (cm)" />
                                    <x-text-input name="height" class="mt-1 block w-full"
                                        value="{{ old('height', $encounter->height) }}" />
                                </div>

                                <div>
                                    <x-input-label value="Berat (kg)" />
                                    <x-text-input name="weight" class="mt-1 block w-full"
                                        value="{{ old('weight', $encounter->weight) }}" />
                                </div>

                                <div>
                                    <x-input-label value="Systole" />
                                    <x-text-input name="systole" class="mt-1 block w-full"
                                        value="{{ old('systole', $encounter->systole) }}" />
                                </div>

                                <div>
                                    <x-input-label value="Diastole" />
                                    <x-text-input name="diastole" class="mt-1 block w-full"
                                        value="{{ old('diastole', $encounter->diastole) }}" />
                                </div>

                                <div>
                                    <x-input-label value="Heart Rate" />
                                    <x-text-input name="heart_rate" class="mt-1 block w-full"
                                        value="{{ old('heart_rate', $encounter->heart_rate) }}" />
                                </div>

                                <div>
                                    <x-input-label value="Respiration Rate" />
                                    <x-text-input name="respiration_rate" class="mt-1 block w-full"
                                        value="{{ old('respiration_rate', $encounter->respiration_rate) }}" />
                                </div>

                                <div>
                                    <x-input-label value="Suhu (°C)" />
                                    <x-text-input name="temperature" class="mt-1 block w-full"
                                        value="{{ old('temperature', $encounter->temperature) }}" />
                                </div>

                                <div>
                                    <x-input-label value="SpO2" />
                                    <x-text-input name="spo2" class="mt-1 block w-full"
                                        value="{{ old('spo2', $encounter->spo2) }}" />
                                </div>

                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <x-primary-button>Simpan Perubahan</x-primary-button>
                            <a href="{{ route('doctor.encounters.show', $encounter) }}">
                                <x-secondary-button>
                                    Detail Pemeriksaan
                                </x-secondary-button>
                            </a>

                            <a href="{{ route('doctor.encounters.index') }}" class="text-gray-600 hover:underline">
                                Kembali
                            </a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
