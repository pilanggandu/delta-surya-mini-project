<?php

namespace App\Http\Controllers;

use App\Models\Encounter;
use App\Models\Prescription;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $start = now()->startOfDay();
        $end   = now()->endOfDay();

        $todayEncounters = Encounter::whereBetween('encountered_at', [$start, $end])->count();

        $todayPrescriptions = Prescription::whereBetween('created_at', [$start, $end])->count();

        return view('welcome', compact('todayEncounters', 'todayPrescriptions'));
    }
}
