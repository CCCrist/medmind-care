<?php

use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\InstitutionDashboardController;
use App\Http\Controllers\PatientDashboardController;
use App\Http\Controllers\PractitionerConsultationController;
use App\Http\Controllers\TriageController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('welcome'));

Route::middleware(['auth', 'role:patient'])->group(function () {
    Route::get('/dashboard', [PatientDashboardController::class, 'index'])->name('dashboard');
    Route::get('/triage/emergency-alert', [TriageController::class, 'emergencyAlert'])->name('triage.emergency');
    Route::get('/triage/{category}', [TriageController::class, 'create'])->name('triage.create');
    Route::post('/triage/{category}', [TriageController::class, 'store'])->name('triage.store');
    Route::get('/consultations/{consultation}', [ConsultationController::class, 'show'])->name('consultations.show');
    Route::post('/consultations/{consultation}/messages', [ConsultationController::class, 'sendMessage'])->name('consultations.messages');
    Route::get('/booking/{triage}', [App\Http\Controllers\BookingController::class, 'select'])->name('booking.select');
    Route::post('/booking/{triage}', [App\Http\Controllers\BookingController::class, 'store'])->name('booking.store');
});

Route::middleware(['auth', 'role:doctor,psychologist'])->prefix('practitioner')->name('practitioner.')->group(function () {
    Route::get('/dashboard', [PractitionerConsultationController::class, 'index'])->name('dashboard');
    Route::get('/consultations/{consultation}', [PractitionerConsultationController::class, 'show'])->name('consultations.show');
    Route::post('/consultations/{consultation}/messages', [PractitionerConsultationController::class, 'sendMessage'])->name('consultations.messages');
    Route::post('/consultations/{consultation}/complete', [PractitionerConsultationController::class, 'complete'])->name('consultations.complete');
});

Route::middleware(['auth', 'role:institution_admin,super_admin'])->prefix('institution')->name('institution.')->group(function () {
    Route::get('/dashboard', [InstitutionDashboardController::class, 'index'])->name('dashboard');
});

require __DIR__.'/auth.php';