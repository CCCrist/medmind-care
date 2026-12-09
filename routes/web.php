<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\InstitutionDashboardController;
use App\Http\Controllers\PatientDashboardController;
use App\Http\Controllers\PractitionerConsultationController;
use App\Http\Controllers\PractitionerScheduleController;
use App\Http\Controllers\TriageController;
use App\Http\Controllers\InsuranceClaimController;
use App\Http\Controllers\PharmacyOrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('welcome'));

// Verifikasi publik keaslian E-Prescription / Catatan Klinis
Route::get('/verify/prescription/{consultation}', [ConsultationController::class, 'verifyPrescription'])
    ->name('prescription.verify');

Route::middleware(['auth', 'role:patient'])->group(function () {
    Route::get('/dashboard', [PatientDashboardController::class, 'index'])->name('dashboard');
    Route::get('/triage/emergency-alert', [TriageController::class, 'emergencyAlert'])->name('triage.emergency');
    Route::get('/triage/{category}', [TriageController::class, 'create'])->name('triage.create');
    Route::post('/triage/{category}', [TriageController::class, 'store'])->name('triage.store');
    Route::get('/booking/{triage}', [BookingController::class, 'select'])->name('booking.select');
    Route::post('/booking/{triage}', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/consultations/{consultation}', [ConsultationController::class, 'show'])->name('consultations.show');
    Route::post('/consultations/{consultation}/messages', [ConsultationController::class, 'sendMessage'])->name('consultations.messages');
    Route::get('/consultations/{consultation}/pdf', [ConsultationController::class, 'downloadPrescription'])->name('consultations.pdf');
    Route::post('/institution/redeem', [App\Http\Controllers\PatientDashboardController::class, 'redeemCode'])->name('patient.redeem');
    Route::get('/consultations/{consultation}/payment', [App\Http\Controllers\PaymentController::class, 'checkout'])->name('consultations.payment');
    Route::post('/consultations/{consultation}/payment/confirm', [App\Http\Controllers\PaymentController::class, 'confirmSandbox'])->name('consultations.payment.confirm');
    Route::post('/consultations/{consultation}/redeem-pharmacy', [PharmacyOrderController::class, 'storeFromConsultation'])
        ->name('consultations.redeem-pharmacy');
    Route::post('/insurance-policies', [ConsultationController::class, 'storePolicy'])
        ->name('patient.policies.store');
});

Route::middleware(['auth', 'role:doctor,psychologist'])->prefix('practitioner')->name('practitioner.')->group(function () {
    Route::get('/dashboard', [PractitionerConsultationController::class, 'index'])->name('dashboard');
    Route::get('/consultations/{consultation}', [PractitionerConsultationController::class, 'show'])->name('consultations.show');
    Route::post('/consultations/{consultation}/messages', [PractitionerConsultationController::class, 'sendMessage'])->name('consultations.messages');
    Route::post('/consultations/{consultation}/complete', [PractitionerConsultationController::class, 'complete'])->name('consultations.complete');
    Route::post('/consultations/{consultation}/release-triage', [PractitionerConsultationController::class, 'releaseTriage'])
        ->name('consultations.release-triage');

    // Manajemen Status Online & Jadwal Mandiri Praktisi
    Route::get('/schedules', [PractitionerScheduleController::class, 'index'])->name('schedules.index');
    Route::post('/schedules/toggle-availability', [PractitionerScheduleController::class, 'toggleAvailability'])->name('schedules.toggle');
    Route::post('/schedules', [PractitionerScheduleController::class, 'store'])->name('schedules.store');
    Route::delete('/schedules/{schedule}', [PractitionerScheduleController::class, 'destroy'])->name('schedules.destroy');
});

Route::middleware(['auth', 'role:institution_admin,super_admin'])
    ->prefix('institution')
    ->name('institution.')
    ->group(function () {
        Route::get('/dashboard', [InstitutionDashboardController::class, 'index'])->name('dashboard');
        Route::get('/report/pdf', [InstitutionDashboardController::class, 'exportPdf'])->name('report.pdf');
        Route::get('/audit-logs', [InstitutionDashboardController::class, 'auditLogs'])->name('audit-logs');
    });

// Portal Apotek Mitra (Pharmacist)
Route::middleware(['auth', 'role:pharmacist'])->prefix('pharmacy')->name('pharmacy.')->group(function () {
    Route::get('/dashboard', [PharmacyOrderController::class, 'index'])->name('dashboard');
    Route::post('/orders/{order}/status', [PharmacyOrderController::class, 'updateStatus'])->name('orders.status');
});

// Portal Verifikator Asuransi / TPA (Insurance Verifier)
Route::middleware(['auth', 'role:insurance_verifier'])->prefix('insurance')->name('insurance.')->group(function () {
    Route::get('/dashboard', [InsuranceClaimController::class, 'index'])->name('dashboard');
    Route::post('/claims/{claim}/decide', [InsuranceClaimController::class, 'decide'])->name('claims.decide');
});

Route::post('/webhooks/payment', [App\Http\Controllers\PaymentController::class, 'webhook'])->name('webhooks.payment');

require __DIR__.'/auth.php';