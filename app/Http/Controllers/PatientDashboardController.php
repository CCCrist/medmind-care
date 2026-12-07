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

    public function redeemCode(\Illuminate\Http\Request $request)
    {
        $request->validate(['access_code' => 'required|string|max:50']);

        $institution = \App\Models\Institution::where('access_code', strtoupper(trim($request->access_code)))
            ->where('is_active', true)
            ->first();

        if (!$institution) {
            return back()->withErrors(['access_code' => 'Kode akses institusi tidak ditemukan atau sudah tidak aktif.']);
        }

        $segment = $institution->type === 'campus' ? 'b2b_student' : 'b2b_employee';

        \Illuminate\Support\Facades\Auth::user()->update([
            'institution_id' => $institution->id,
            'segment' => $segment,
        ]);

        return back()->with('success', 'Berhasil terhubung dengan ' . $institution->name . '! Kuota subsidi bulanan Anda kini aktif.');
    }
}