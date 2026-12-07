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
}