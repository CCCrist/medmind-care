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

        return view('practitioner.consultation', compact('consultation', 'patientHistory'));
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
        $data = $request->validate([
            'clinical_recommendation' => 'required|string',
            'prescription_notes' => 'nullable|string',
            'follow_up_action' => 'required|string',
        ]);
        $consultation->update(array_merge($data, ['status' => 'completed']));
        return back()->with('success', 'Rekomendasi klinis berhasil dikirim dan sesi telah diselesaikan.');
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