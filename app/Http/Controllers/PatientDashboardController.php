<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;

class PatientDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user()->load('institution');
        $consultations = $user->patientConsultations()->with('practitioner')->latest()->get();
        return view('patient.dashboard', compact('user', 'consultations'));
    }
}