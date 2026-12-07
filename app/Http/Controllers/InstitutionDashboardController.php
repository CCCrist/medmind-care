<?php
namespace App\Http\Controllers;
use App\Models\Consultation;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class InstitutionDashboardController extends Controller
{
    public function index()
    {
        $institution = Auth::user()->institution;
        $membersCount = $institution ? User::where('institution_id', $institution->id)->where('role', 'patient')->count() : 0;
        $totalSessions = $institution ? Consultation::whereHas('patient', fn ($q) => $q->where('institution_id', $institution->id))->count() : 0;

        return view('institution.dashboard', compact('institution', 'membersCount', 'totalSessions'));
    }
}