<?php

namespace App\Http\Controllers;

use App\Models\PractitionerSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PractitionerScheduleController extends Controller
{
    public function index()
    {
        $user = Auth::user()->load(['practitionerProfile', 'schedules' => function ($q) {
            $q->orderBy('day_of_week')->orderBy('start_time');
        }]);

        $days = [
            0 => 'Minggu',
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
        ];

        return view('practitioner.schedules', compact('user', 'days'));
    }

    public function toggleAvailability()
    {
        $profile = Auth::user()->practitionerProfile;
        if ($profile) {
            $profile->update(['is_available' => !$profile->is_available]);
        }

        return back()->with('success', 'Status ketersediaan konsultasi langsung berhasil diperbarui.');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'day_of_week' => ['required', 'integer', 'min:0', 'max:6'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'slot_duration_minutes' => ['required', 'integer', 'in:15,30,45,60'],
        ]);

        PractitionerSchedule::create([
            'practitioner_id' => Auth::id(),
            'day_of_week' => $data['day_of_week'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'slot_duration_minutes' => $data['slot_duration_minutes'],
            'is_active' => true,
        ]);

        return back()->with('success', 'Slot jadwal praktik baru berhasil ditambahkan.');
    }

    public function destroy(PractitionerSchedule $schedule)
    {
        abort_if($schedule->practitioner_id !== Auth::id(), 403);
        $schedule->delete();

        return back()->with('success', 'Jadwal praktik berhasil dihapus.');
    }
}