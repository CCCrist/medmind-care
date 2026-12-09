<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\InsuranceClaim;
use App\Models\InsuranceProvider;
use App\Models\Medicine;
use App\Models\PatientPolicy;
use App\Models\Pharmacy;
use App\Models\PractitionerSchedule;
use App\Models\TriageAssessment;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ConsultationController extends Controller
{
    public function selectPractitioner(TriageAssessment $triage)
    {
        abort_if($triage->user_id !== Auth::id(), 403);

        $roleNeeded = $triage->category === 'psychological' ? 'psychologist' : 'doctor';
        $practitioners = User::where('role', $roleNeeded)
            ->with(['practitionerProfile', 'schedules'])
            ->get();

        $user = Auth::user()->load('institution');
        $hasFreeQuota = false;

        if ($user->segment === 'b2b_student' && $user->institution) {
            $usedThisMonth = Consultation::where('patient_id', $user->id)
                ->where('payment_status', 'paid')
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count();
            $hasFreeQuota = $usedThisMonth < $user->institution->free_quota_per_month;
        }

        $activePolicy = $user->insurancePolicies()
            ->with('provider')
            ->where('status', 'active')
            ->whereDate('valid_until', '>=', now())
            ->first();

        return view('patient.select-practitioner', compact('triage', 'practitioners', 'hasFreeQuota', 'activePolicy'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'triage_id' => ['required', 'exists:triage_assessments,id'],
            'practitioner_id' => ['required', 'exists:users,id'],
            'consultation_mode' => ['required', 'in:on_demand,scheduled'],
            'schedule_id' => ['nullable', 'exists:practitioner_schedules,id'],
            'scheduled_date' => ['nullable', 'date', 'after_or_equal:today'],
        ]);

        $triage = TriageAssessment::where('id', $validated['triage_id'])
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $practitioner = User::with('practitionerProfile')->findOrFail($validated['practitioner_id']);
        $user = Auth::user()->load('institution');

        $scheduledAt = now();
        if ($validated['consultation_mode'] === 'scheduled') {
            $request->validate([
                'schedule_id' => ['required', 'exists:practitioner_schedules,id'],
                'scheduled_date' => ['required', 'date', 'after_or_equal:today'],
            ]);

            $schedule = PractitionerSchedule::where('id', $validated['schedule_id'])
                ->where('practitioner_id', $practitioner->id)
                ->where('is_active', true)
                ->firstOrFail();

            $scheduledAt = Carbon::parse($validated['scheduled_date'] . ' ' . $schedule->start_time);
        }

        $fee = $practitioner->practitionerProfile?->consultation_fee ?? 50000;
        $isFreeB2b = false;

        if ($user->segment === 'b2b_student' && $user->institution) {
            $usedThisMonth = Consultation::where('patient_id', $user->id)
                ->where('payment_status', 'paid')
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count();

            if ($usedThisMonth < $user->institution->free_quota_per_month) {
                $isFreeB2b = true;
                $fee = 0;
            }
        }

        $roomSlug = 'MedMindCare-' . Str::upper(Str::random(8));

        $consultation = Consultation::create([
            'patient_id' => $user->id,
            'practitioner_id' => $practitioner->id,
            'triage_assessment_id' => $triage->id,
            'consultation_mode' => $validated['consultation_mode'],
            'scheduled_at' => $scheduledAt,
            'status' => $isFreeB2b ? 'waiting' : 'pending_payment',
            'payment_status' => $isFreeB2b ? 'paid' : 'unpaid',
            'amount_charged' => $fee,
            'meeting_room_url' => "https://meet.jit.si/{$roomSlug}",
        ]);

        if ($isFreeB2b) {
            return redirect()->route('consultations.show', $consultation)
                ->with('success', 'Kuota B2B aktif! Sesi konsultasi berhasil dijadwalkan gratis.');
        }

        return redirect()->route('consultations.payment', $consultation);
    }

    public function payment(Consultation $consultation)
    {
        abort_if($consultation->patient_id !== Auth::id(), 403);
        if ($consultation->payment_status === 'paid') {
            return redirect()->route('consultations.show', $consultation);
        }

        $consultation->load(['practitioner.practitionerProfile', 'triageAssessment']);

        $activePolicy = Auth::user()->insurancePolicies()
            ->with('provider')
            ->where('status', 'active')
            ->whereDate('valid_until', '>=', now())
            ->where('remaining_limit', '>=', $consultation->amount_charged)
            ->first();

        $providers = InsuranceProvider::where('is_active', true)->orderBy('name')->get();

        return view('patient.payment', compact('consultation', 'activePolicy', 'providers'));
    }

    public function storePolicy(Request $request)
    {
        $validated = $request->validate([
            'insurance_provider_id' => ['required', 'exists:insurance_providers,id'],
            'policy_number' => ['required', 'string', 'max:100'],
            'card_number' => ['nullable', 'string', 'max:100'],
        ]);

        PatientPolicy::updateOrCreate(
            [
                'insurance_provider_id' => $validated['insurance_provider_id'],
                'policy_number' => strtoupper(trim($validated['policy_number'])),
            ],
            [
                'user_id' => Auth::id(),
                'card_number' => $validated['card_number'] ?? '8000-' . rand(1000, 9999) . '-' . rand(1000, 9999),
                'annual_limit' => 5000000,
                'remaining_limit' => 5000000,
                'valid_until' => now()->addYear(),
                'status' => 'active',
            ]
        );

        return back()->with('success', 'Polis asuransi berhasil ditautkan dan diverifikasi aktif! Silakan pilih opsi Cashless Asuransi di bawah.');
    }

    public function pay(Request $request, Consultation $consultation)
    {
        abort_if($consultation->patient_id !== Auth::id(), 403);

        $validated = $request->validate([
            'payment_method' => ['required', 'in:qris,va_bca,ewallet,insurance'],
        ]);

        if ($validated['payment_method'] === 'insurance') {
            $activePolicy = Auth::user()->insurancePolicies()
                ->with('provider')
                ->where('status', 'active')
                ->whereDate('valid_until', '>=', now())
                ->where('remaining_limit', '>=', $consultation->amount_charged)
                ->first();

            if (!$activePolicy) {
                return back()->with('error', 'Polis asuransi aktif tidak ditemukan atau sisa plafon tidak mencukupi. Tautkan polis terlebih dahulu.');
            }

            DB::transaction(function () use ($consultation, $activePolicy) {
                $consultation->update([
                    'payment_status' => 'paid',
                    'status' => 'waiting',
                ]);

                InsuranceClaim::updateOrCreate(
                    ['consultation_id' => $consultation->id],
                    [
                        'claim_number' => 'CLM-' . now()->format('Y') . '-' . strtoupper(substr(uniqid(), -5)),
                        'patient_policy_id' => $activePolicy->id,
                        'icd10_code' => 'Z00.0',
                        'claimed_amount' => (int) $consultation->amount_charged,
                        'approved_amount' => 0,
                        'status' => 'submitted',
                    ]
                );
            });

            return redirect()->route('consultations.show', $consultation)
                ->with('success', 'Penjaminan Cashless Asuransi (' . $activePolicy->provider->name . ') berhasil diaktifkan! Sesi konsultasi siap dimulai.');
        }

        $consultation->update([
            'payment_status' => 'paid',
            'status' => 'waiting',
        ]);

        return redirect()->route('consultations.show', $consultation)
            ->with('success', 'Pembayaran mandiri dikonfirmasi. Anda telah terhubung ke ruang konsultasi.');
    }

    public function show(Consultation $consultation)
    {
        abort_if($consultation->patient_id !== Auth::id(), 403);
        if ($consultation->payment_status !== 'paid') {
            return redirect()->route('consultations.payment', $consultation);
        }

        $consultation->load([
            'practitioner.practitionerProfile',
            'triageAssessment',
            'messages.sender',
            'prescriptionOrder.pharmacy',
            'prescriptionOrder.items',
            'insuranceClaim.policy.provider',
        ]);

        $pharmacies = Pharmacy::where('is_active', true)->get();
        $medicines = Medicine::where('is_active', true)->get();
        $activePolicy = Auth::user()->insurancePolicies()
            ->with('provider')
            ->where('status', 'active')
            ->whereDate('valid_until', '>=', now())
            ->first();

        return view('patient.consultation', compact('consultation', 'pharmacies', 'medicines', 'activePolicy'));
    }

    public function sendMessage(Request $request, Consultation $consultation)
    {
        abort_if($consultation->patient_id !== Auth::id(), 403);
        $validated = $request->validate(['message' => ['required', 'string', 'max:2000']]);

        $consultation->messages()->create([
            'sender_id' => Auth::id(),
            'message' => $validated['message'],
        ]);

        if ($consultation->status === 'waiting') {
            $consultation->update(['status' => 'active']);
        }

        return back();
    }

    public function downloadPrescription(Consultation $consultation)
    {
        abort_if($consultation->patient_id !== Auth::id(), 403);
        abort_if($consultation->status !== 'completed', 403, 'Dokumen hanya tersedia setelah sesi selesai.');

        $consultation->load([
            'patient',
            'practitioner.practitionerProfile',
            'triageAssessment',
            'prescriptionOrder.items',
            'prescriptionOrder.pharmacy',
        ]);

        $verifyUrl = route('prescription.verify', $consultation);

        $qrSvg = QrCode::format('svg')->size(90)->margin(1)->generate($verifyUrl);
        $qrBase64 = 'data:image/svg+xml;base64,' . base64_encode($qrSvg);

        $pdf = Pdf::loadView('pdf.prescription', [
            'consultation' => $consultation,
            'verifyUrl' => $verifyUrl,
            'qrBase64' => $qrBase64,
        ])->setPaper('a4', 'portrait');

        $isReferral = str_contains($consultation->follow_up_action, 'Rujukan');
        $prefix = $isReferral ? 'MedMind-Surat-Rujukan-Sesi-' : 'MedMind-Rekomendasi-Sesi-';

        return $pdf->download($prefix . $consultation->id . '.pdf');
    }

    public function verifyPrescription(Consultation $consultation)
    {
        abort_if($consultation->status !== 'completed', 404);
        $consultation->load(['patient', 'practitioner.practitionerProfile', 'prescriptionOrder.items']);

        return view('public.verify-prescription', compact('consultation'));
    }
}