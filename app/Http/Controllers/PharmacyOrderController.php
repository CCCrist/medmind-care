<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\InsuranceClaim;
use App\Models\PrescriptionOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PharmacyOrderController extends Controller
{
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
                $existingClaim = $consultation->insuranceClaim;

                if ($existingClaim && $existingClaim->status === 'submitted') {
                    // Gabungkan biaya obat ke berkas klaim konsultasi yang sudah terbentuk
                    $existingClaim->update([
                        'prescription_order_id' => $order->id,
                        'claimed_amount' => (int) $consultation->amount_charged + $totalMedicineCost,
                    ]);
                } elseif (!$existingClaim) {
                    InsuranceClaim::create([
                        'claim_number' => 'CLM-' . now()->format('Y') . '-' . strtoupper(substr(uniqid(), -5)),
                        'consultation_id' => $consultation->id,
                        'prescription_order_id' => $order->id,
                        'patient_policy_id' => $activePolicy->id,
                        'icd10_code' => 'Z00.0',
                        'claimed_amount' => (int) $consultation->amount_charged + $totalMedicineCost,
                        'approved_amount' => 0,
                        'status' => 'submitted',
                    ]);
                }
            }
        });

        return back()->with('success', 'Resep obat berhasil diteruskan ke apotek pilihan Anda' . ($activePolicy ? ' dan otomatis digabungkan ke pengajuan klaim cashless!' : '.'));
    }

    public function index()
    {
        $user = Auth::user()->load('pharmacy');

        $query = PrescriptionOrder::with([
            'patient',
            'pharmacy',
            'items',
            'consultation.practitioner',
            'insuranceClaim.policy.provider',
        ])->whereNotNull('pharmacy_id');

        // Filter khusus pesanan milik apotek tempat apoteker bertugas
        if ($user->pharmacy_id) {
            $query->where('pharmacy_id', $user->pharmacy_id);
        }

        $orders = $query->latest('updated_at')->get();

        return view('pharmacy.dashboard', compact('orders', 'user'));
    }

    public function updateStatus(Request $request, PrescriptionOrder $order)
    {
        $user = Auth::user();
        if ($user->pharmacy_id && $order->pharmacy_id !== $user->pharmacy_id) {
            abort(403, 'Pesanan resep ini bukan ditujukan untuk apotek Anda.');
        }

        if ($order->status === 'completed') {
            return back()->with('error', 'Pesanan ' . $order->rx_code . ' sudah selesai diserahkan dan tidak dapat diubah lagi.');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:pending_pharmacy,preparing,dispatched,completed'],
        ]);

        $order->update([
            'status' => $validated['status'],
            'dispensed_at' => $validated['status'] === 'completed' ? now() : null,
        ]);

        $label = match ($validated['status']) {
            'preparing' => 'Sedang Diracik / Disiapkan',
            'dispatched' => 'Siap Diambil / Dikirim',
            'completed' => 'Selesai Diserahkan',
            default => 'Menunggu Konfirmasi Apotek',
        };

        return back()->with('success', 'Status resep ' . $order->rx_code . ' diperbarui menjadi: ' . $label . '.');
    }
}