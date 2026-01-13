<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Buat Pemeriksaan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('doctor.encounters.store') }}" class="space-y-6">
                        @csrf

                        <div>
                            <x-input-label for="patient_id" value="Pasien" />
                            <select id="patient_id" name="patient_id"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                required>
                                <option value="">-- pilih --</option>
                                @foreach ($patients as $p)
                                    <option value="{{ $p->id }}" @selected(old('patient_id') === $p->id)>
                                        {{ $p->medical_record_no . ' - ' . $p->name }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('patient_id')" />
                        </div>

                        <div>
                            <x-input-label for="encountered_at" value="Waktu Pemeriksaan" />
                            <x-text-input id="encountered_at" name="encountered_at" type="datetime-local"
                                class="mt-1 block w-full" :value="old('encountered_at')" required />
                            <x-input-error class="mt-2" :messages="$errors->get('encountered_at')" />
                        </div>

                        <div>
                            <x-input-label for="notes" value="Catatan Dokter" />
                            <textarea id="notes" name="notes" rows="4"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('notes') }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('notes')" />
                        </div>

                        <div class="border-t pt-4">
                            <div class="font-medium text-gray-800">Tanda tanda vital</div>
                            <div class="mt-3 grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <x-input-label value="Tinggi (cm)" />
                                    <x-text-input name="height" class="mt-1 block w-full" :value="old('height')" />
                                    <x-input-error class="mt-2" :messages="$errors->get('height_cm')" />
                                </div>
                                <div>
                                    <x-input-label value="Berat (kg)" />
                                    <x-text-input name="weight" class="mt-1 block w-full" :value="old('weight')" />
                                    <x-input-error class="mt-2" :messages="$errors->get('weight_kg')" />
                                </div>
                                <div>
                                    <x-input-label value="Systole" />
                                    <x-text-input name="systole" class="mt-1 block w-full" :value="old('systole')" />
                                    <x-input-error class="mt-2" :messages="$errors->get('systole')" />
                                </div>
                                <div>
                                    <x-input-label value="Diastole" />
                                    <x-text-input name="diastole" class="mt-1 block w-full" :value="old('diastole')" />
                                    <x-input-error class="mt-2" :messages="$errors->get('diastole')" />
                                </div>
                                <div>
                                    <x-input-label value="Heart Rate" />
                                    <x-text-input name="heart_rate" class="mt-1 block w-full" :value="old('heart_rate')" />
                                    <x-input-error class="mt-2" :messages="$errors->get('heart_rate')" />
                                </div>
                                <div>
                                    <x-input-label value="Respiration Rate" />
                                    <x-text-input name="respiration_rate" class="mt-1 block w-full"
                                        :value="old('respiration_rate')" />
                                    <x-input-error class="mt-2" :messages="$errors->get('respiration_rate')" />
                                </div>
                                <div>
                                    <x-input-label value="Suhu (°C)" />
                                    <x-text-input name="temperature" class="mt-1 block w-full" :value="old('temperature')" />
                                    <x-input-error class="mt-2" :messages="$errors->get('temperature')" />
                                </div>
                                <div>
                                    <x-input-label value="SpO2" />
                                    <x-text-input name="spo2" class="mt-1 block w-full" :value="old('spo2')" />
                                    <x-input-error class="mt-2" :messages="$errors->get('spo2')" />
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <x-primary-button>Simpan</x-primary-button>
                            <a href="{{ route('doctor.encounters.index') }}" class="text-gray-600 hover:underline">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
