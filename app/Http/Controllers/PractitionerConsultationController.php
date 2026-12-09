<?php
namespace App\Http\Controllers;
use App\Models\Consultation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PractitionerConsultationController extends Controller
{
    public function index()
    {
        $practitionerId = Auth::id();

        $activeConsultations = Consultation::with(['patient', 'triageAssessment'])
            ->where('practitioner_id', $practitionerId)
            ->whereIn('status', ['waiting', 'in_progress'])
            ->orderByRaw('COALESCE(scheduled_at, created_at) ASC')
            ->get();

        $completed = Consultation::with(['patient', 'triageAssessment'])
            ->where('practitioner_id', $practitionerId)
            ->where('status', 'completed')
            ->latest()
            ->get();

        $stats = [
            'active' => $activeConsultations->count(),
            'completed' => $completed->count(),
            'critical' => $activeConsultations->filter(fn ($c) => $c->triageAssessment?->is_red_flag)->count(),
        ];

        return view('practitioner.dashboard', compact('activeConsultations', 'completed', 'stats'));
    }

    public function show(Consultation $consultation)
    {
        abort_if($consultation->practitioner_id !== Auth::id(), 403);
        if ($consultation->status === 'waiting') {
            $consultation->update(['status' => 'in_progress']);
        }
        $consultation->load(['patient', 'triageAssessment', 'messages.sender']);

        $category = $consultation->triageAssessment->category ?? 'medical';
        $patientHistory = \App\Models\TriageAssessment::where('patient_id', $consultation->patient_id)
            ->where('category', $category)
            ->orderBy('created_at', 'asc')
            ->get();

        \App\Models\AuditLog::create([
            'user_id' => Auth::id(),
            'consultation_id' => $consultation->id,
            'action' => 'VIEW_CONFIDENTIAL_TRIAGE',
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'metadata' => ['patient_id' => $consultation->patient_id],
        ]);

        $medicines = \App\Models\Medicine::where('is_active', true)->orderBy('name')->get();

        return view('practitioner.consultation', compact('consultation', 'patientHistory', 'medicines'));
    }

    public function sendMessage(Request $request, Consultation $consultation)
    {
        abort_if($consultation->practitioner_id !== Auth::id(), 403);
        $request->validate(['message' => 'required|string|max:2000']);
        $consultation->messages()->create(['sender_id' => Auth::id(), 'message' => $request->message]);
        return back();
    }

    public function complete(Request $request, Consultation $consultation)
    {
        abort_if($consultation->practitioner_id !== Auth::id(), 403);

        $isPsychologist = Auth::user()->role === 'psychologist';

        $validated = $request->validate([
            'clinical_recommendation' => ['required', 'string', 'max:3000'],
            'prescription_notes' => ['nullable', 'string', 'max:2000'],
            'follow_up_action' => ['required', 'string', 'max:255'],
            'medicine_ids' => ['nullable', 'array'],
            'medicine_ids.*' => ['exists:medicines,id'],
        ]);

        // Psikolog dilarang meresepkan obat farmakologis secara hukum/klinis
        if ($isPsychologist) {
            $validated['medicine_ids'] = [];
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($consultation, $validated, $isPsychologist) {
            $consultation->update([
                'status' => 'completed',
                'clinical_recommendation' => $validated['clinical_recommendation'],
                'prescription_notes' => $isPsychologist ? null : ($validated['prescription_notes'] ?? null),
                'follow_up_action' => $validated['follow_up_action'],
            ]);

            if (!$isPsychologist && !empty($validated['medicine_ids']) && !$consultation->prescriptionOrder) {
                $medicines = \App\Models\Medicine::whereIn('id', $validated['medicine_ids'])->get();
                $totalCost = $medicines->sum('base_price');

                $order = \App\Models\PrescriptionOrder::create([
                    'consultation_id' => $consultation->id,
                    'patient_id' => $consultation->patient_id,
                    'pharmacy_id' => null,
                    'rx_code' => 'RX-' . now()->format('Y') . '-' . strtoupper(substr(uniqid(), -5)),
                    'status' => 'awaiting_patient_pharmacy',
                    'total_medicine_cost' => $totalCost,
                    'covered_by_insurance' => 0,
                    'patient_copay' => $totalCost,
                ]);

                foreach ($medicines as $med) {
                    $order->items()->create([
                        'medicine_id' => $med->id,
                        'medicine_name' => $med->name,
                        'dosage' => 'Sesuai instruksi dokter pada catatan resep',
                        'quantity' => 1,
                        'unit_price' => $med->base_price,
                    ]);
                }
            }
        });

        return back()->with('success', $isPsychologist
            ? 'Sesi konseling psikologis telah diselesaikan dan rekomendasi/rujukan psikiater diterbitkan.'
            : 'Sesi konsultasi medis telah diselesaikan dan resep obat diteruskan ke pasien.');
    }

    public function releaseTriage(Consultation $consultation)
    {
        abort_if($consultation->practitioner_id !== Auth::id(), 403);

        $triage = $consultation->triageAssessment;

        // Validasi ketat hukum & keselamatan pasien: hanya boleh dibuka jika skor < 12 dan tanpa Red Flag
        if (!$triage || $triage->total_score >= 12 || $triage->is_red_flag) {
            return back()->withErrors([
                'triage_release' => 'Berdasarkan kebijakan keselamatan klinis, hasil triase dengan skor >= 12 atau berstatus Red Flag tidak dapat dibuka langsung ke pasien.',
            ]);
        }

        $triage->update([
            'is_released_to_patient' => true,
            'released_at' => now(),
        ]);

        return back()->with('success', 'Hasil skrining awal telah diotorisasi dan dibagikan ke ruang konsultasi pasien.');
    }
}