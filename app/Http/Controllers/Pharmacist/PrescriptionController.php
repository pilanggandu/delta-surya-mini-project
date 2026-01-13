<?php

namespace App\Http\Controllers\Pharmacist;

use App\Http\Controllers\Controller;
use App\Models\Prescription;
use App\Services\MedicineApiService;
use App\Services\MedicinePriceService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Barryvdh\DomPDF\Facade\Pdf;

class PrescriptionController extends Controller
{

    public function index(): View
    {
        $prescriptions = Prescription::with(['patient','doctor','encounter'])
            ->orderByDesc('created_at')
            ->get();

        return view('prescriptions.index', compact('prescriptions'));
    }

    public function show(
        Prescription $prescription,
        MedicineApiService $api,
        MedicinePriceService $priceService
    ): View {
        abort_if($prescription->isLocked(), 404);

        $encounter = $prescription->encounter;

        $rows = [];

        foreach ($prescription->lines as $line) {
            $prices = $api->prices($line->medicine_id);

            $unit = $priceService->resolve(
                $prices,
                $encounter->encountered_at
            );

            $rows[] = [
                'name' => $line->medicine_name,
                'qty' => $line->qty,
                'price' => $unit,
                'total' => $unit * $line->qty
            ];
        }

        $grandTotal = collect($rows)->sum('total');

        return view('prescriptions.partials.show', compact(
            'prescription','rows','grandTotal'
        ));
    }

    public function serve(Prescription $prescription): RedirectResponse
    {
        abort_if($prescription->isLocked(), 403);

        $prescription->update([
            'status' => Prescription::STATUS_SERVED,
            'served_at' => now(),
        ]);

        return redirect()
            ->route('pharmacy.prescriptions.index')
            ->with('open_receipt', route('pharmacy.prescriptions.receipt', $prescription));
    }
    
    public function receipt(
        Prescription $prescription,
        MedicineApiService $api,
        MedicinePriceService $priceService
    ) {
        abort_if($prescription->status !== Prescription::STATUS_SERVED, 403);

        $encounter = $prescription->encounter;

        $rows = [];

        foreach ($prescription->lines as $line) {
            $prices = $api->prices($line->medicine_id);
            $unit = $priceService->resolve($prices, $encounter->encountered_at);

            $rows[] = [
                'name' => $line->medicine_name,
                'qty' => $line->qty,
                'price' => $unit,
                'total' => $unit * $line->qty,
            ];
        }

        $grandTotal = collect($rows)->sum('total');

        return Pdf::loadView('prescriptions.reports.index', [
            'prescription' => $prescription,
            'rows' => $rows,
            'grandTotal' => $grandTotal
        ])->download("resi-{$prescription->id}.pdf");
    }
}
