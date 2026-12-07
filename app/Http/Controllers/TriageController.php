<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\TriageAssessment;
use App\Models\User;
use App\Services\BillingResolverService;
use App\Services\GroqSoapService;
use App\Services\TriageEngineService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TriageController extends Controller
{
    public function __construct(
        protected TriageEngineService $triageEngine,
        protected GroqSoapService $soapService,
        protected BillingResolverService $billingResolver
    ) {}

    /**
     * Tampilkan halaman kuesioner triase (medical / psychological).
     */
    public function create(string $category)
    {
        abort_unless(in_array($category, ['medical', 'psychological'], true), 404);

        return view('patient.triage', [
            'category' => $category,
        ]);
    }

    /**
     * Proses kuesioner, hitung skor & prediksi, dan buat sesi konsultasi.
     */
    public function store(Request $request, string $category)
    {
        abort_unless(in_array($category, ['medical', 'psychological'], true), 404);

        if ($category === 'psychological') {
            $validated = $request->validate([
                'answers' => ['required', 'array', 'size:10'],
                'answers.*' => ['required', 'integer', 'min:0', 'max:3'],
            ]);
        } else {
            $validated = $request->validate([
                'red_flags' => ['nullable', 'array'],
                'red_flags.*' => ['string'],
                'keluhan_utama' => ['required', 'string', 'max:100'],
                'deskripsi_keluhan' => ['required', 'string', 'max:1000'],
                'durasi_skor' => ['required', 'integer', 'min:1', 'max:4'],
                'skala_nyeri' => ['required', 'integer', 'min:1', 'max:10'],
                'suhu' => ['nullable', 'numeric', 'min:34', 'max:43'],
                'alergi' => ['nullable', 'string', 'max:255'],
                'ada_komorbid' => ['required', 'in:0,1'],
            ]);
        }

        $result = $this->triageEngine->evaluate($category, $validated);
        $patient = Auth::user();

        // Simpan catatan triase terlebih dahulu
        $triage = TriageAssessment::create([
            'patient_id' => $patient->id,
            'category' => $category,
            'raw_answers' => $result['raw_answers'],
            'total_score' => $result['total_score'],
            'severity_level' => $result['severity_level'],
            'probability_json' => $result['probability_json'],
            'is_red_flag' => $result['is_red_flag'],
            'ai_soap_summary' => null,
        ]);

        // Blokir sesi jika terdeteksi Red Flag darurat
        if ($result['block_session']) {
            return redirect()->route('triage.emergency');
        }

        // Hasilkan ringkasan SOAP menggunakan Groq API (dengan fallback aman)
        $soapSummary = $this->soapService->generateSoap(
            $category,
            $result['raw_answers'],
            $result['total_score'],
            $result['severity_level'],
            $result['probability_json']
        );

        $triage->update(['ai_soap_summary' => $soapSummary]);

        // Cari praktisi yang sesuai kategori (doctor untuk medical, psychologist untuk psychological)
        $targetRole = $category === 'medical' ? 'doctor' : 'psychologist';
        $practitioner = User::where('role', $targetRole)->firstOrFail();

        // Hitung tarif berdasarkan segmen B2C / B2B & potong kuota jika berlaku
        $billing = $this->billingResolver->resolveAndConsumeQuota($patient, $category);

        $consultation = DB::transaction(function () use ($triage, $patient, $practitioner, $billing) {
            $session = Consultation::create([
                'triage_id' => $triage->id,
                'patient_id' => $patient->id,
                'practitioner_id' => $practitioner->id,
                'billing_type' => $billing['billing_type'],
                'amount_charged' => $billing['amount_charged'],
                'status' => 'waiting',
            ]);

            $session->update([
                'meeting_room_url' => 'https://meet.jit.si/MedMind-Sesi-' . $session->id,
            ]);

            return $session;
        });

        return redirect()
            ->route('consultations.show', $consultation)
            ->with('success', 'Skrining berhasil dikirim. Anda telah terhubung dengan ' . $practitioner->name . '.');
    }

    /**
     * Halaman peringatan darurat jika Red Flag terdeteksi.
     */
    public function emergencyAlert()
    {
        return view('patient.emergency-alert');
    }
}