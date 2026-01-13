<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class MedicineApiService
{
    private string $base;

    public function __construct()
    {
        $this->base = rtrim(config('services.medicine.base'), '/');
    }

    public function token(): string
    {
        if (Cache::has('medicine_api_token')) {
            return Cache::get('medicine_api_token');
        }

        $response = Http::post($this->base . '/auth', [
            'email'    => config('services.medicine.email'),
            'password' => config('services.medicine.password'),
        ]);

        if (! $response->ok()) {
            Log::error('Medicine API auth failed', [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);

            throw new RuntimeException('Failed to authenticate to Medicine API');
        }

        $data = $response->json();

        Cache::put(
            'medicine_api_token',
            $data['access_token'],
            max(60, $data['expires_in'] - 60)
        );

        return $data['access_token'];
    }

    public function medicines(): array
    {
        $response = Http::withToken($this->token())
            ->get($this->base . '/medicines');

        if (! $response->ok()) {
            Log::error('Medicine API medicines failed', [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);

            throw new RuntimeException('Failed to fetch medicines from API');
        }

        return $response->json()['medicines'];
    }

    public function prices(string $medicineId): array
    {
        $response = Http::withToken($this->token())
            ->get($this->base . "/medicines/{$medicineId}/prices");

        if (! $response->ok()) {
            Log::error('Medicine API prices failed', [
                'medicine_id' => $medicineId,
                'status'      => $response->status(),
                'body'        => $response->body(),
            ]);

            throw new RuntimeException('Failed to fetch medicine prices');
        }

        return $response->json()['prices'];
    }
}
