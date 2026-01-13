<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpsertPrescriptionRequest;
use App\Models\Encounter;
use App\Services\MedicineApiService;
use App\Services\PrescriptionService;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\RedirectResponse;

class PrescriptionController extends Controller
{
    public function __construct(
        protected PrescriptionService $service
    ) {
    }

    
    public function edit(Encounter $encounter, MedicineApiService $api)
    {
        $this->authorize('update', $encounter);

        $prescription = $this->service->getOrCreateForEncounter($encounter);

        abort_if($prescription->isLocked(),403);

        $medicines = $api->medicines();

        return view('prescriptions.partials.edit', compact(
            'encounter','prescription','medicines'
        ));
    }

    public function upsert(UpsertPrescriptionRequest $request, Encounter $encounter): RedirectResponse
    {
        $this->authorize('update', $encounter);

        try {
            $this->service->upsertForEncounter($encounter, $request->validated());
        } catch (RuntimeException $e) {
            return back()->withErrors(['prescription' => $e->getMessage()]);
        }

        return redirect()
            ->route('doctor.encounters.show', $encounter)
            ->with('success', 'Resep berhasil disimpan.');
    }

    public function cancel(Encounter $encounter)
    {
        $prescription = $encounter->prescription;

        abort_if(!$prescription || $prescription->isLocked(),403);

        $prescription->update([
            'status' => Prescription::STATUS_CANCELLED
        ]);

        return back()->with('success','Resep dibatalkan');
    }

}
