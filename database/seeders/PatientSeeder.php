<?php

namespace Database\Seeders;

use App\Models\Patient;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PatientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            Patient::create([
                'medical_record_no' => 'RM' . str_pad((string) $i, 6, '0', STR_PAD_LEFT),
                'name' => 'Pasien ' . $i,
                'birth_date' => now()->subYears(rand(5, 80))->subDays(rand(0, 365))->toDateString(),
                'phone' => '08' . rand(111111111, 999999999),
                'address' => 'Alamat pasien ' . $i,
            ]);
        }
    }
}
