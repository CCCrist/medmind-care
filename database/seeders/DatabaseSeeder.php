<?php

namespace Database\Seeders;

use App\Models\Institution;
use App\Models\PractitionerProfile;
use App\Models\PractitionerSchedule;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $unpam = Institution::create([
            'name' => 'Universitas Pamulang',
            'type' => 'campus',
            'email_domain' => 'unpam.ac.id',
            'access_code' => 'UNPAM2026',
            'monthly_quota_per_user' => 2,
            'plan_price_per_user' => 35000,
        ]);

        $campus = Institution::create([
            'name' => 'Universitas Mitra Nusantara',
            'type' => 'campus',
            'email_domain' => 'univ.ac.id',
            'access_code' => 'UNIV2026',
            'monthly_quota_per_user' => 2,
            'plan_price_per_user' => 35000,
        ]);

        $corp = Institution::create([
            'name' => 'PT Teknologi Maju Bersama',
            'type' => 'corporate',
            'email_domain' => 'corp.com',
            'access_code' => 'CORP2026',
            'monthly_quota_per_user' => 3,
            'plan_price_per_user' => 50000,
        ]);

        $pwd = Hash::make('password123');

        // Akun Pasien, Mahasiswa, & Karyawan
        User::create(['name' => 'Crist Natanael', 'email' => 'pasien@test.com', 'password' => $pwd, 'role' => 'patient', 'segment' => 'b2c_general']);
        User::create(['name' => 'Mahasiswa UNPAM', 'email' => 'mahasiswa@unpam.ac.id', 'password' => $pwd, 'role' => 'patient', 'segment' => 'b2b_student', 'institution_id' => $unpam->id]);
        User::create(['name' => 'Budi Santoso (Mahasiswa)', 'email' => 'mahasiswa@univ.ac.id', 'password' => $pwd, 'role' => 'patient', 'segment' => 'b2b_student', 'institution_id' => $campus->id]);
        User::create(['name' => 'Rina Wijaya (Karyawan)', 'email' => 'karyawan@corp.com', 'password' => $pwd, 'role' => 'patient', 'segment' => 'b2b_employee', 'institution_id' => $corp->id]);

        // 3 Dokter Umum
        $doctors = [
            ['name' => 'dr. Andi Pratama, M.Kes', 'email' => 'dokter@healthtech.com', 'str' => 'STR-31111001234567', 'spec' => 'Dokter Umum — Penyakit Akut', 'avail' => true, 'start' => '08:00', 'end' => '14:00'],
            ['name' => 'dr. Nadia Larasati', 'email' => 'dokter2@healthtech.com', 'str' => 'STR-31111009876543', 'spec' => 'Dokter Umum — Kesehatan Keluarga', 'avail' => true, 'start' => '13:00', 'end' => '20:00'],
            ['name' => 'dr. Reza Mahendra', 'email' => 'dokter3@healthtech.com', 'str' => 'STR-31111005554433', 'spec' => 'Dokter Umum — Konsultasi Malam', 'avail' => false, 'start' => '18:00', 'end' => '22:00'],
        ];

        foreach ($doctors as $d) {
            $u = User::create(['name' => $d['name'], 'email' => $d['email'], 'password' => $pwd, 'role' => 'doctor']);
            PractitionerProfile::create(['user_id' => $u->id, 'license_type' => 'STR_SIP', 'license_number' => $d['str'], 'specialization' => $d['spec'], 'consultation_fee' => 25000, 'student_fee' => 15000, 'is_available' => $d['avail']]);
            for ($day = 0; $day <= 6; $day++) {
                PractitionerSchedule::create(['practitioner_id' => $u->id, 'day_of_week' => $day, 'start_time' => $d['start'], 'end_time' => $d['end'], 'slot_duration_minutes' => 30]);
            }
        }

        // 3 Psikolog Klinis
        $psychologists = [
            ['name' => 'Sarah Kusuma, M.Psi., Psikolog', 'email' => 'psikolog@healthtech.com', 'sipp' => 'SIPP-2024089912', 'spec' => 'Psikolog Klinis — Kecemasan & Burnout', 'avail' => true, 'start' => '09:00', 'end' => '15:00'],
            ['name' => 'Dimas Ardiansyah, M.Psi., Psikolog', 'email' => 'psikolog2@healthtech.com', 'sipp' => 'SIPP-2024071120', 'spec' => 'Psikolog Klinis — Stres Akademik & Karir', 'avail' => true, 'start' => '13:00', 'end' => '19:00'],
            ['name' => 'Citra Maharani, M.Psi., Psikolog', 'email' => 'psikolog3@healthtech.com', 'sipp' => 'SIPP-2024064489', 'spec' => 'Psikolog Klinis — Relasi & Regulasi Emosi', 'avail' => false, 'start' => '16:00', 'end' => '21:00'],
        ];

        foreach ($psychologists as $p) {
            $u = User::create(['name' => $p['name'], 'email' => $p['email'], 'password' => $pwd, 'role' => 'psychologist']);
            PractitionerProfile::create(['user_id' => $u->id, 'license_type' => 'SIPP', 'license_number' => $p['sipp'], 'specialization' => $p['spec'], 'consultation_fee' => 120000, 'student_fee' => 45000, 'is_available' => $p['avail']]);
            for ($day = 0; $day <= 6; $day++) {
                PractitionerSchedule::create(['practitioner_id' => $u->id, 'day_of_week' => $day, 'start_time' => $p['start'], 'end_time' => $p['end'], 'slot_duration_minutes' => 45]);
            }
        }

        // Admin Institusi
        User::create(['name' => 'Admin HR Korporasi', 'email' => 'admin@corp.com', 'password' => $pwd, 'role' => 'institution_admin', 'institution_id' => $corp->id]);
        User::create(['name' => 'Admin Kemahasiswaan UNPAM', 'email' => 'admin@unpam.ac.id', 'password' => $pwd, 'role' => 'institution_admin', 'institution_id' => $unpam->id]);
    }
}