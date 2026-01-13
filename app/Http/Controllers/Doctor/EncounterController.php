<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEncounterRequest;
use App\Http\Requests\UpdateEncounterRequest;
use App\Models\Encounter;
use App\Models\Patient;
use App\Models\User;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\RedirectResponse;

class EncounterController extends Controller
{
    public function index(): View
    {
        $doctor = auth()->user();

        $encounters = Encounter::with(['patient','prescription'])
            ->where('doctor_id', auth()->id())
            ->orderByDesc('encountered_at')
            ->paginate(10);

        return view('encounters.index', compact('encounters'));
    }

    public function create(): View
    {
        $this->authorize('create', Encounter::class);

        $patients = Patient::query()
            ->orderBy('medical_record_no')
            ->get(['id', 'medical_record_no', 'name']);

        return view('encounters.partials.create', compact('patients'));
    }

    public function store(StoreEncounterRequest $request): RedirectResponse
    {
        $this->authorize('create', Encounter::class);

        $doctor = $request->user();

        $encounter = Encounter::create(array_merge(
            $request->validated(),
            ['doctor_id' => $doctor->id]
        ));

        return redirect()
            ->route('doctor.encounters.show', $encounter)
            ->with('success', 'Pemeriksaan berhasil dibuat.');
    }

    public function show(Encounter $encounter): View
    {
        $this->authorize('view', $encounter);

        $encounter->load(['patient', 'attachments', 'prescription.lines']);

        return view('encounters.partials.show', compact('encounter'));
    }

    public function edit(Encounter $encounter): View
    {
        $this->authorize('update', $encounter);
        
        abort_if(
            $encounter->prescription && $encounter->prescription->isLocked(),
            403,
            'Pemeriksaan ini sudah diproses apotek'
        );

        return view('encounters.partials.edit', compact('encounter'));
    }

    public function update(UpdateEncounterRequest $request, Encounter $encounter): RedirectResponse
    {
        $this->authorize('update', $encounter);

        abort_if(
            $encounter->prescription && $encounter->prescription->isLocked(),
            403,
            'Pemeriksaan ini sudah diproses apotek'
        );

        $encounter->fill($request->validated());
        $encounter->save();

        return redirect()
            ->route('doctor.encounters.show', $encounter)
            ->with('success', 'Pemeriksaan berhasil diperbarui.');
    }
}
