<?php

namespace App\Http\Controllers\Pharmacist;

use App\Http\Controllers\Controller;
use App\Models\Prescription;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $today = Prescription::whereDate('created_at', today())->count();

        $waiting = Prescription::where('status','created')->count();

        $served = Prescription::where('status','served')->count();

        return view('pharmacy.dashboard', compact(
            'today','waiting','served'
        ));
    }
}
