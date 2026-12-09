<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\InsuranceClaim;
use App\Models\Medicine;
use App\Models\Pharmacy;
use App\Models\PrescriptionOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PharmacyOrderController extends Controller
{
    /**
     * Pasien menebus resep dari sesi konsultasi selesai (Otomatis cek polis asuransi cashless).
     */
    public function storeFromConsultation(Request $request, Consultation $consultation)
    {
        abort_if($consultation->patient_id !== Auth::id(), 403);
        abort_if($consultation->status !== 'completed', 403, 'Sesi konsultasi belum diselesaikan praktisi.');

        $order = $consultation->prescriptionOrder;
        abort_if(!$order, 404, 'Tidak ada resep obat dari praktisi pada sesi ini.');

        if ($order->pharmacy_id !== null) {
            return back()->with('success', 'Apotek tujuan sudah dipilih sebelumnya.');
        }

        $validated = $request->validate([
            'pharmacy_id' => ['required', 'exists:pharmacies,id'],
            'use_insurance' => ['nullable', 'boolean'],
        ]);

        $totalMedicineCost = (int) $order->total_medicine_cost;

        $activePolicy = null;
        if ($request->boolean('use_insurance')) {
            $activePolicy = Auth::user()->insurancePolicies()
                ->where('status', 'active')
                ->whereDate('valid_until', '>=', now())
                ->where('remaining_limit', '>=', $totalMedicineCost)
                ->first();
        }

        $coveredAmount = $activePolicy ? $totalMedicineCost : 0;
        $patientCopay = max(0, $totalMedicineCost - $coveredAmount);

        DB::transaction(function () use ($order, $consultation, $validated, $totalMedicineCost, $coveredAmount, $patientCopay, $activePolicy) {
            $order->update([
                'pharmacy_id' => $validated['pharmacy_id'],
                'status' => 'pending_pharmacy',
                'covered_by_insurance' => $coveredAmount,
                'patient_copay' => $patientCopay,
            ]);

            if ($activePolicy) {
                $totalClaim = $totalMedicineCost + (int) $consultation->amount_charged;

                InsuranceClaim::create([
                    'claim_number' => 'CLM-' . now()->format('Y') . '-' . strtoupper(substr(uniqid(), -5)),
                    'consultation_id' => $consultation->id,
                    'prescription_order_id' => $order->id,
                    'patient_policy_id' => $activePolicy->id,
                    'icd10_code' => 'Z00.0',
                    'claimed_amount' => $totalClaim,
                    'approved_amount' => 0,
                    'status' => 'submitted',
                ]);
            }
        });

        return back()->with('success', 'Resep obat dari dokter berhasil dikirim ke apotek mitra' . ($activePolicy ? ' beserta klaim cashless asuransi!' : '.'));
    }

    /**
     * Dasbor Kerja Apoteker.
     */
    public function index()
    {
        $orders = PrescriptionOrder::with(['patient', 'pharmacy', 'items', 'consultation.practitioner', 'insuranceClaim.policy.provider'])
            ->whereNotNull('pharmacy_id')
            ->latest()
            ->get();

        return view('pharmacy.dashboard', compact('orders'));
    }

    /**
     * Apoteker memperbarui status penyiapan / penyerahan obat.
     */
    public function updateStatus(Request $request, PrescriptionOrder $order)
    {
        $request->validate([
            'status' => ['required', 'in:preparing,dispatched,completed'],
        ]);

        $order->update([
            'status' => $request->status,
            'dispensed_at' => $request->status === 'completed' ? now() : $order->dispensed_at,
        ]);

        return back()->with('success', 'Status pesanan resep ' . $order->rx_code . ' berhasil diperbarui.');
    }
}