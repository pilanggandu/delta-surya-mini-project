<?php

use App\Http\Controllers\Doctor\DashboardController;
use App\Http\Controllers\Doctor\EncounterAttachmentController;
use App\Http\Controllers\Doctor\EncounterController;
use App\Http\Controllers\Doctor\PrescriptionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Pharmacist\DashboardController as PharmacistDashboardController;
use App\Http\Controllers\Pharmacist\PrescriptionController as PharmacistPrescriptionController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:doctor'])
    ->prefix('doctor')
    ->name('doctor.')
    ->group(function () {
        Route::get('/dashboard', DashboardController::class)->name('dashboard');
        Route::get('/encounters', [EncounterController::class, 'index'])->name('encounters.index');
        Route::get('/encounters/create', [EncounterController::class, 'create'])->name('encounters.create');
        Route::post('/encounters', [EncounterController::class, 'store'])->name('encounters.store');
        Route::get('/encounters/{encounter}', [EncounterController::class, 'show'])->name('encounters.show');
        Route::get('/encounters/{encounter}/edit', [EncounterController::class, 'edit'])->name('encounters.edit');
        Route::put('/encounters/{encounter}', [EncounterController::class, 'update'])->name('encounters.update');

        Route::post('/encounters/{encounter}/attachments', [EncounterAttachmentController::class, 'store'])->name('encounter_attachments.store');
        Route::delete('/encounter-attachments/{attachment}', [EncounterAttachmentController::class, 'destroy'])->name('encounter_attachments.destroy');

        Route::get('/encounters/{encounter}/prescription/edit', [PrescriptionController::class, 'edit'])->name('prescriptions.edit');
        Route::put('/encounters/{encounter}/prescription', [PrescriptionController::class, 'upsert'])->name('prescriptions.upsert');
        Route::put('/encounters/{encounter}/prescription/cancel', [PrescriptionController::class, 'cancel'])->name('prescriptions.cancel');
    });

Route::middleware(['auth', 'role:pharmacist'])
    ->prefix('pharmacy')
    ->name('pharmacy.')
    ->group(function () {
        Route::get('/dashboard', PharmacistDashboardController::class)->name('dashboard');
        Route::get('/prescriptions', [PharmacistPrescriptionController::class, 'index'])->name('prescriptions.index');
        Route::get('/prescriptions/{prescription}', [PharmacistPrescriptionController::class, 'show'])->name('prescriptions.show');
        Route::put('/prescriptions/{prescription}/serve', [PharmacistPrescriptionController::class, 'serve'])->name('prescriptions.serve');
        Route::get('/prescriptions/{prescription}/receipt', [PharmacistPrescriptionController::class, 'receipt'])->name('prescriptions.receipt');
    });

require __DIR__.'/auth.php';
