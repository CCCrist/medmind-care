<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\InsuranceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function checkout(Consultation $consultation)
    {
        abort_if($consultation->patient_id !== Auth::id(), 403);

        if ($consultation->payment_status === 'paid') {
            return redirect()->route('consultations.show', $consultation);
        }

        $consultation->load(['practitioner.practitionerProfile']);

        $activePolicy = Auth::user()
            ->insurancePolicies()
            ->with('provider')
            ->where('status', 'active')
            ->whereDate('valid_until', '>=', now())
            ->orderByDesc('remaining_limit')
            ->get()
            ->first(fn ($policy) => $policy->isEligible((int) $consultation->amount_charged));

        $providers = InsuranceProvider::where('is_active', true)->orderBy('name')->get();

        return view('patient.payment', compact('consultation', 'activePolicy', 'providers'));
    }

    /**
     * Simulasi pembayaran instan untuk pengujian/demo tanpa akun merchant aktif,
     * sekaligus siap dihubungkan ke Midtrans Snap / Xendit Invoice.
     */
    public function confirmSandbox(Request $request, Consultation $consultation)
    {
        abort_if($consultation->patient_id !== Auth::id(), 403);

        $consultation->update([
            'payment_status' => 'paid',
            'paid_at' => now(),
        ]);

        return redirect()
            ->route('consultations.show', $consultation)
            ->with('success', 'Pembayaran berhasil diverifikasi (' . $consultation->payment_reference . '). Ruang konsultasi aktif.');
    }

    /**
     * Endpoint Webhook untuk Midtrans / Xendit (Production).
     */
    public function webhook(Request $request)
    {
        $orderId = $request->input('order_id') ?? $request->input('external_id');
        $status = $request->input('transaction_status') ?? $request->input('status');

        $consultation = Consultation::where('payment_reference', $orderId)->first();
        if (!$consultation) {
            return response()->json(['message' => 'Invoice not found'], 404);
        }

        if (in_array(strtolower((string) $status), ['settlement', 'capture', 'paid'], true)) {
            $consultation->update([
                'payment_status' => 'paid',
                'paid_at' => now(),
            ]);
        }

        return response()->json(['received' => true]);
    }
}