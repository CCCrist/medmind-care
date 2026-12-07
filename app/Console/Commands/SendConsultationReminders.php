<?php

namespace App\Console\Commands;

use App\Models\Consultation;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendConsultationReminders extends Command
{
    protected $signature = 'consultations:send-reminders';
    protected $description = 'Kirim pengingat otomatis untuk sesi konsultasi yang akan dimulai dalam 30 menit';

    public function handle(): int
    {
        $upcoming = Consultation::with(['patient', 'practitioner'])
            ->where('status', 'waiting')
            ->where('payment_status', 'paid')
            ->whereNull('reminder_sent_at')
            ->whereBetween('scheduled_at', [now(), now()->addMinutes(30)])
            ->get();

        foreach ($upcoming as $session) {
            // Catat notifikasi di log sistem (siap disambungkan ke Mail::to($session->patient)->queue(...))
            Log::info("REMINDER SESI #{$session->id}: Pasien {$session->patient->name} & {$session->practitioner->name} pada {$session->scheduled_at}. Link: {$session->meeting_room_url}");

            $session->messages()->create([
                'sender_id' => $session->practitioner_id,
                'message' => '[Pengingat Otomatis] Sesi konsultasi Anda dijadwalkan dimulai dalam waktu kurang dari 30 menit. Silakan bersiap dan gunakan tombol Video Call jika diperlukan.',
            ]);

            $session->update(['reminder_sent_at' => now()]);
        }

        $this->info("Berhasil memproses {$upcoming->count()} pengingat sesi.");
        return self::SUCCESS;
    }
}