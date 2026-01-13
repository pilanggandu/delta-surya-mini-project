<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Encounter;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $doctorId = auth()->id();

        $todayEncounters = Encounter::whereDate('encountered_at', today())
            ->where('doctor_id', $doctorId)
            ->count();

        $waitingPharmacy = Encounter::where('doctor_id', $doctorId)
            ->whereHas('prescription', fn($q) => $q->where('status','created'))
            ->count();

        $served = Encounter::where('doctor_id', $doctorId)
            ->whereHas('prescription', fn($q) => $q->where('status','served'))
            ->count();

        return view('doctor.dashboard', compact(
            'todayEncounters','waitingPharmacy','served'
        ));
    }
}
