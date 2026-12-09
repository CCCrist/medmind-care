<?php

namespace App\Http\Controllers;

use App\Models\InsuranceClaim;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InsuranceClaimController extends Controller
{
    public function index()
    {
        $claims = InsuranceClaim::with([
            'consultation.patient',
            'consultation.practitioner',
            'consultation.triageAssessment',
            'prescriptionOrder.items',
            'policy.provider',
        ])->latest()->get();

        return view('insurance.dashboard', compact('claims'));
    }

    public function decide(Request $request, InsuranceClaim $claim)
    {
        $validated = $request->validate([
            'decision' => ['required', 'in:approved,rejected'],
            'verifier_notes' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($claim, $validated) {
            if ($validated['decision'] === 'approved' && $claim->status !== 'approved') {
                $claim->update([
                    'status' => 'approved',
                    'approved_amount' => $claim->claimed_amount,
                    'verifier_notes' => $validated['verifier_notes'] ?? 'Klaim sesuai indikasi klinis SOAP & polis aktif.',
                    'verified_by' => Auth::id(),
                    'verified_at' => now(),
                ]);

                // Potong sisa plafon tahunan polis pasien secara otomatis
                $policy = $claim->policy;
                $policy->update([
                    'remaining_limit' => max(0, $policy->remaining_limit - $claim->claimed_amount),
                ]);
            } elseif ($validated['decision'] === 'rejected') {
                $claim->update([
                    'status' => 'rejected',
                    'approved_amount' => 0,
                    'verifier_notes' => $validated['verifier_notes'] ?? 'Tidak memenuhi ketentuan manfaat polis.',
                    'verified_by' => Auth::id(),
                    'verified_at' => now(),
                ]);
            }
        });

        return back()->with('success', 'Keputusan klaim ' . $claim->claim_number . ' telah dicatat.');
    }
}