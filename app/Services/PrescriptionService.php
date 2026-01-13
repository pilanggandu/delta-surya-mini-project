<?php

namespace App\Services;

use App\Models\Encounter;
use App\Models\Prescription;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PrescriptionService
{

    public function getOrCreateForEncounter(Encounter $encounter): Prescription
    {
        return DB::transaction(function () use ($encounter) {

            $encounter = Encounter::query()
                ->whereKey($encounter->id)
                ->lockForUpdate()
                ->firstOrFail();

            $prescription = Prescription::query()
                ->where('encounter_id', $encounter->id)
                ->lockForUpdate()
                ->first();

            if (! $prescription) {
                $prescription = Prescription::create([
                    'encounter_id' => $encounter->id,
                    'patient_id'   => $encounter->patient_id,
                    'doctor_id'    => $encounter->doctor_id,
                    'status'       => Prescription::STATUS_CREATED,
                ]);
            }

            return $prescription;
        });
    }

    public function upsertForEncounter(Encounter $encounter, array $payload): Prescription
    {
        return DB::transaction(function () use ($encounter, $payload) {
            $encounter = Encounter::query()
                ->whereKey($encounter->id)
                ->lockForUpdate()
                ->firstOrFail();

            $prescription = Prescription::query()
                ->where('encounter_id', $encounter->id)
                ->lockForUpdate()
                ->first();

            if (! $prescription) {
                $prescription = Prescription::create([
                    'encounter_id' => $encounter->id,
                    'patient_id' => $encounter->patient_id,
                    'doctor_id' => $encounter->doctor_id,
                    'status' => Prescription::STATUS_CREATED,
                    'note' => $payload['note'] ?? null,
                ]);
            } else {
                if ($prescription->isLocked()) {
                    throw new RuntimeException('Resep sudah diproses apoteker dan tidak bisa diubah.');
                }

                $prescription->note = $payload['note'] ?? $prescription->note;
                $prescription->save();
            }

            $lines = collect($payload['lines'] ?? []);

            if ($lines->isEmpty()) {
                throw new RuntimeException('Resep tidak boleh kosong.');
            }

            $incomingMedicineIds = $lines->pluck('medicine_id')->all();
            $prescription->lines()->whereNotIn('medicine_id', $incomingMedicineIds)->delete();

            foreach ($lines as $line) {
                $prescription->lines()->updateOrCreate(
                    [
                        'prescription_id' => $prescription->id,
                        'medicine_id' => $line['medicine_id'],
                    ],
                    [
                        'medicine_name' => $line['medicine_name'] ?? null,
                        'qty' => $line['qty'],
                        'dose' => $line['dose'],
                        'frequency' => $line['frequency'] ?? null,
                        'duration_days' => $line['duration_days'] ?? null,
                        'note' => $line['note'] ?? null,
                    ]
                );
            }

            return $prescription->load('lines');
        });
    }
}
