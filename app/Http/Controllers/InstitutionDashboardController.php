<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Consultation;
use App\Models\TriageAssessment;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class InstitutionDashboardController extends Controller
{
    public function index()
    {
        $institution = Auth::user()->institution;
        $memberIds = $institution
            ? User::where('institution_id', $institution->id)->where('role', 'patient')->pluck('id')
            : collect();

        $totalSessions = Consultation::whereIn('patient_id', $memberIds)->count();
        $subsidizedSessions = Consultation::whereIn('patient_id', $memberIds)
            ->where('billing_type', 'b2b_subsidized')
            ->count();

        // Statistik agregat anonim kategori urgensi (tanpa identitas individu)
        $severityBreakdown = TriageAssessment::whereIn('patient_id', $memberIds)
            ->selectRaw('severity_level, COUNT(*) as total')
            ->groupBy('severity_level')
            ->pluck('total', 'severity_level')
            ->toArray();

        $estimatedBilling = $subsidizedSessions * ($institution->plan_price_per_user ?? 35000);

        return view('institution.dashboard', [
            'institution' => $institution,
            'membersCount' => $memberIds->count(),
            'totalSessions' => $totalSessions,
            'subsidizedSessions' => $subsidizedSessions,
            'severityBreakdown' => $severityBreakdown,
            'estimatedBilling' => $estimatedBilling,
        ]);
    }

    public function exportPdf()
    {
        $institution = Auth::user()->institution;
        $memberIds = User::where('institution_id', $institution->id)->where('role', 'patient')->pluck('id');
        $subsidizedCount = Consultation::whereIn('patient_id', $memberIds)
            ->where('billing_type', 'b2b_subsidized')
            ->count();

        $pdf = Pdf::loadView('pdf.institution-billing', [
            'institution' => $institution,
            'membersCount' => $memberIds->count(),
            'subsidizedCount' => $subsidizedCount,
            'unitPrice' => $institution->plan_price_per_user,
            'totalAmount' => $subsidizedCount * $institution->plan_price_per_user,
        ]);

        return $pdf->download('Laporan-Wellness-B2B-' . now()->format('Y-m') . '.pdf');
    }

    public function auditLogs()
    {
        $logs = AuditLog::with(['user', 'consultation'])->latest()->paginate(20);
        return view('institution.audit-logs', compact('logs'));
    }
}