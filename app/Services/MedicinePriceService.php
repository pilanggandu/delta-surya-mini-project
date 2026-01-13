<?php

namespace App\Services;

use Carbon\Carbon;
use RuntimeException;

class MedicinePriceService
{
    public function resolve(array $prices, Carbon $date): int
    {
        foreach ($prices as $p) {
            $start = Carbon::parse($p['start_date']['value']);
            $end = $p['end_date']['value']
                ? Carbon::parse($p['end_date']['value'])
                : null;

            if ($date->between($start, $end ?? $date)) {
                return $p['unit_price'];
            }
        }

        throw new RuntimeException('Harga obat tidak ditemukan untuk tanggal tersebut');
    }
}
