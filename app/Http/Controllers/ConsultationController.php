<?php
namespace App\Http\Controllers;
use App\Models\Consultation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConsultationController extends Controller
{
    public function show(Consultation $consultation)
    {
        abort_if($consultation->patient_id !== Auth::id(), 403);
        $consultation->load(['practitioner', 'messages.sender']);
        // UU PDP: Jangan muat atau kirim triageAssessment ke view pasien
        return view('patient.consultation', compact('consultation'));
    }

    public function sendMessage(Request $request, Consultation $consultation)
    {
        abort_if($consultation->patient_id !== Auth::id(), 403);
        $request->validate(['message' => 'required|string|max:2000']);
        $consultation->messages()->create(['sender_id' => Auth::id(), 'message' => $request->message]);
        return back();
    }
}