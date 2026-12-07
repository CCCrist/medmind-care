<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\TriageAssessment;
use App\Models\User;
use App\Services\BillingResolverService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function __construct(
        protected BillingResolverService $billingResolver
    ) {}

    /**
     * Tampilkan daftar praktisi sesuai kategori triase beserta pilihan waktu.
     */
    public function select(Request $request, TriageAssessment $triage)
    {
        abort_if($triage->patient_id !== Auth::id(), 403);
        abort_if($triage->block_session ?? false, 403);

        // Jika triase ini sudah punya sesi konsultasi, langsung masuk ke ruang sesi
        if ($triage->consultation) {
            return redirect()->route('consultations.show', $triage->consultation);
        }

        $targetRole = $triage->category === 'medical' ? 'doctor' : 'psychologist';
        $selectedDate = $request->query('date', now()->toDateString());
        $carbonDate = Carbon::parse($selectedDate);
        $dayOfWeek = $carbonDate->dayOfWeek;

        $practitioners = User::with(['practitionerProfile', 'schedules' => function ($q) use ($dayOfWeek) {
                $q->where('day_of_week', $dayOfWeek)->where('is_active', true);
            }])
            ->where('role', $targetRole)
            ->get()
            ->map(function ($doc) use ($carbonDate) {
                // Hitung antrean aktif untuk mode On-Demand
                $doc->active_queue = Consultation::where('practitioner_id', $doc->id)
                    ->whereIn('status', ['waiting', 'in_progress'])
                    ->count();

                // Susun slot waktu tersedia untuk tanggal terpilih
                $slots = [];
                $bookedTimes = Consultation::where('practitioner_id', $doc->id)
                    ->whereDate('scheduled_at', $carbonDate->toDateString())
                    ->where('status', '!=', 'cancelled')
                    ->pluck('scheduled_at')
                    ->map(fn ($dt) => Carbon::parse($dt)->format('H:i'))
                    ->toArray();

                foreach ($doc->schedules as $sched) {
                    $cursor = Carbon::parse($carbonDate->toDateString() . ' ' . $sched->start_time);
                    $end = Carbon::parse($carbonDate->toDateString() . ' ' . $sched->end_time);

                    while ($cursor->copy()->addMinutes($sched->slot_duration_minutes)->lte($end)) {
                        $timeStr = $cursor->format('H:i');
                        $isPast = $carbonDate->isToday() && $cursor->lte(now());

                        if (!$isPast && !in_array($timeStr, $bookedTimes, true)) {
                            $slots[] = $timeStr;
                        }
                        $cursor->addMinutes($sched->slot_duration_minutes);
                    }
                }

                $doc->available_slots = $slots;
                return $doc;
            });

        return view('patient.booking', [
            'triage' => $triage,
            'practitioners' => $practitioners,
            'selectedDate' => $carbonDate->toDateString(),
            'patient' => Auth::user(),
        ]);
    }

    /**
     * Simpan pilihan praktisi dan jadwal (On-Demand / Scheduled).
     */
    public function store(Request $request, TriageAssessment $triage)
    {
        abort_if($triage->patient_id !== Auth::id(), 403);

        $validated = $request->validate([
            'practitioner_id' => ['required', 'exists:users,id'],
            'consultation_mode' => ['required', 'in:on_demand,scheduled'],
            'scheduled_date' => ['required_if:consultation_mode,scheduled', 'nullable', 'date'],
            'scheduled_time' => ['required_if:consultation_mode,scheduled', 'nullable', 'string'],
        ]);

        $practitioner = User::findOrFail($validated['practitioner_id']);
        $scheduledAt = now();

        if ($validated['consultation_mode'] === 'scheduled') {
            $scheduledAt = Carbon::parse($validated['scheduled_date'] . ' ' . $validated['scheduled_time']);

            // Validasi anti-bentrok slot
            $exists = Consultation::where('practitioner_id', $practitioner->id)
                ->where('scheduled_at', $scheduledAt)
                ->where('status', '!=', 'cancelled')
                ->exists();

            if ($exists) {
                return back()->withErrors(['scheduled_time' => 'Maaf, jam tersebut baru saja dipesan pasien lain. Silakan pilih jam lain.']);
            }
        }

        $billing = $this->billingResolver->resolveAndConsumeQuota(Auth::user(), $triage->category);
        $isFree = ((int) $billing['amount_charged']) === 0;

        $consultation = DB::transaction(function () use ($triage, $practitioner, $billing, $validated, $scheduledAt, $isFree) {
            $session = Consultation::create([
                'triage_id' => $triage->id,
                'patient_id' => Auth::id(),
                'practitioner_id' => $practitioner->id,
                'billing_type' => $billing['billing_type'],
                'amount_charged' => $billing['amount_charged'],
                'payment_status' => $isFree ? 'paid' : 'unpaid',
                'payment_reference' => $isFree ? 'SUBSIDI-B2B' : 'INV-' . strtoupper(uniqid()),
                'paid_at' => $isFree ? now() : null,
                'status' => 'waiting',
                'consultation_mode' => $validated['consultation_mode'],
                'scheduled_at' => $scheduledAt,
            ]);

            $session->update([
                'meeting_room_url' => 'https://meet.jit.si/MedMind-Sesi-' . $session->id,
            ]);

            return $session;
        });

        if (!$isFree) {
            return redirect()->route('consultations.payment', $consultation);
        }

        return redirect()
            ->route('consultations.show', $consultation)
            ->with('success', 'Sesi bersubsidi Rp0 berhasil dikonfirmasi.');

        return redirect()
            ->route('consultations.show', $consultation)
            ->with('success', 'Jadwal berhasil dikonfirmasi bersama ' . $practitioner->name . '.');
    }
}