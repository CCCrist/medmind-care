<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConsultationController extends Controller
{
    public function show(Consultation $consultation)
    {
        abort_if($consultation->patient_id !== Auth::id(), 403);
        $consultation->load(['practitioner.practitionerProfile', 'triageAssessment', 'messages.sender']);
        return view('patient.consultation', compact('consultation'));
    }

    public function sendMessage(Request $request, Consultation $consultation)
    {
        abort_if($consultation->patient_id !== Auth::id(), 403);
        $request->validate(['message' => 'required|string|max:2000']);
        $consultation->messages()->create(['sender_id' => Auth::id(), 'message' => $request->message]);
        return back();
    }

    /**
     * Unduh Rekomendasi Klinis & Resep Digital (PDF).
     */
    public function downloadPrescription(Consultation $consultation)
    {
        abort_if($consultation->patient_id !== Auth::id(), 403);
        abort_if($consultation->status !== 'completed', 403, 'Dokumen hanya tersedia setelah sesi selesai.');

        $consultation->load(['patient', 'practitioner.practitionerProfile']);
        $verifyUrl = route('prescription.verify', $consultation);

        $pdf = Pdf::loadView('pdf.prescription', [
            'consultation' => $consultation,
            'verifyUrl' => $verifyUrl,
        ])->setPaper('a4', 'portrait');

        return $pdf->download('MedMind-Rekomendasi-Sesi-' . $consultation->id . '.pdf');
    }

    /**
     * Halaman publik untuk memvalidasi keaslian dokumen resep/rekomendasi.
     */
    public function verifyPrescription(Consultation $consultation)
    {
        abort_if($consultation->status !== 'completed', 404);
        $consultation->load(['patient', 'practitioner.practitionerProfile']);

        return view('verify.prescription', compact('consultation'));
    }
}