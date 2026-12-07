<?php

namespace Database\Seeders;

use App\Models\Institution;
use App\Models\PractitionerProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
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
            'monthly_quota_per_user' => 2,
            'plan_price_per_user' => 50000,
        ]);

        $pwd = Hash::make('password123');

        User::create(['name' => 'Crist Natanael', 'email' => 'pasien@test.com', 'password' => $pwd, 'role' => 'patient', 'segment' => 'b2c_general']);
        User::create(['name' => 'Budi Santoso (Mahasiswa)', 'email' => 'mahasiswa@univ.ac.id', 'password' => $pwd, 'role' => 'patient', 'segment' => 'b2b_student', 'institution_id' => $campus->id]);
        User::create(['name' => 'Rina Wijaya (Karyawan)', 'email' => 'karyawan@corp.com', 'password' => $pwd, 'role' => 'patient', 'segment' => 'b2b_employee', 'institution_id' => $corp->id]);

        $doctor = User::create(['name' => 'dr. Andi Pratama, M.Kes', 'email' => 'dokter@healthtech.com', 'password' => $pwd, 'role' => 'doctor']);
        PractitionerProfile::create(['user_id' => $doctor->id, 'license_type' => 'STR_SIP', 'license_number' => 'STR-31111001234567', 'specialization' => 'Dokter Umum', 'consultation_fee' => 25000, 'student_fee' => 15000]);

        $psych = User::create(['name' => 'Sarah Kusuma, M.Psi., Psikolog', 'email' => 'psikolog@healthtech.com', 'password' => $pwd, 'role' => 'psychologist']);
        PractitionerProfile::create(['user_id' => $psych->id, 'license_type' => 'SIPP', 'license_number' => 'SIPP-2024089912', 'specialization' => 'Psikolog Klinis Dewasa', 'consultation_fee' => 120000, 'student_fee' => 45000]);

        User::create(['name' => 'Admin HR Korporasi', 'email' => 'admin@corp.com', 'password' => $pwd, 'role' => 'institution_admin', 'institution_id' => $corp->id]);
    }
}