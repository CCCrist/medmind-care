<?php

namespace Database\Seeders;

use App\Models\InsuranceProvider;
use App\Models\Medicine;
use App\Models\PatientPolicy;
use App\Models\Pharmacy;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PharmacyAndInsuranceSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Apotek Mitra
        $apotekPamulang = Pharmacy::updateOrCreate(
            ['license_number' => 'SIA-449/012/DPMPTSP/2026'],
            [
                'name' => 'Apotek MedMind Farma Pamulang',
                'city' => 'Tangerang Selatan',
                'address' => 'Jl. Surya Kencana No. 18, Pamulang Barat',
                'is_active' => true,
            ]
        );

        $apotekSudirman = Pharmacy::updateOrCreate(
            ['license_number' => 'SIA-449/089/DPMPTSP/2026'],
            [
                'name' => 'Apotek Sehat Sentosa Sudirman',
                'city' => 'Jakarta Selatan',
                'address' => 'Jl. Jend. Sudirman Kav. 45, Setiabudi',
                'is_active' => true,
            ]
        );

        // 2. Katalog Obat Formularium
        $medicines = [
            ['sku' => 'MED-PCT500', 'name' => 'Paracetamol 500 mg', 'generic_name' => 'Paracetamol', 'category' => 'otc', 'unit' => 'strip', 'base_price' => 12000],
            ['sku' => 'MED-AMX500', 'name' => 'Amoxicillin 500 mg', 'generic_name' => 'Amoxicillin Trihydrate', 'category' => 'prescription', 'unit' => 'strip', 'base_price' => 18000],
            ['sku' => 'MED-OMP20', 'name' => 'Omeprazole 20 mg', 'generic_name' => 'Omeprazole', 'category' => 'prescription', 'unit' => 'strip', 'base_price' => 24000],
            ['sku' => 'MED-CTZ10', 'name' => 'Cetirizine 10 mg', 'generic_name' => 'Cetirizine HCl', 'category' => 'otc', 'unit' => 'strip', 'base_price' => 15000],
            ['sku' => 'MED-VITB', 'name' => 'Neurobion Forte', 'generic_name' => 'Vitamin B1, B6, B12', 'category' => 'otc', 'unit' => 'strip', 'base_price' => 42000],
        ];

        foreach ($medicines as $med) {
            Medicine::updateOrCreate(['sku' => $med['sku']], $med);
        }

        // 3. Penyedia Asuransi & TPA
        $admedika = InsuranceProvider::updateOrCreate(
            ['code' => 'ADMEDIKA'],
            ['name' => 'AdMedika Corporate TPA', 'type' => 'tpa', 'is_active' => true]
        );

        InsuranceProvider::updateOrCreate(
            ['code' => 'ALLIANZ'],
            ['name' => 'Allianz Life Indonesia', 'type' => 'private_insurance', 'is_active' => true]
        );

        InsuranceProvider::updateOrCreate(
            ['code' => 'BPJS'],
            ['name' => 'BPJS Kesehatan (JKN)', 'type' => 'bpjs', 'is_active' => true]
        );

        // 4. Akun Apoteker Terpisah per Apotek Mitra
        User::updateOrCreate(
            ['email' => 'apoteker.pamulang@healthtech.com'],
            [
                'name' => 'apt. Rina Wulandari, S.Farm. (Cab. Pamulang)',
                'password' => Hash::make('password123'),
                'role' => 'pharmacist',
                'pharmacy_id' => $apotekPamulang->id,
                'segment' => 'b2c_regular',
            ]
        );

        User::updateOrCreate(
            ['email' => 'apoteker.sudirman@healthtech.com'],
            [
                'name' => 'apt. Dimas Pratama, S.Farm. (Cab. Sudirman)',
                'password' => Hash::make('password123'),
                'role' => 'pharmacist',
                'pharmacy_id' => $apotekSudirman->id,
                'segment' => 'b2c_regular',
            ]
        );

        // 5. Akun Verifikator Asuransi
        User::updateOrCreate(
            ['email' => 'klaim@asuransi.com'],
            [
                'name' => 'Budi Santoso (Verifikator Klaim)',
                'password' => Hash::make('password123'),
                'role' => 'insurance_verifier',
                'segment' => 'b2c_regular',
            ]
        );

        // 6. Polis Aktif untuk Akun Demo Pasien Umum
        $patient = User::where('email', 'pasien@test.com')->first();
        if ($patient) {
            PatientPolicy::updateOrCreate(
                ['insurance_provider_id' => $admedika->id, 'policy_number' => 'POL-2026-99812'],
                [
                    'user_id' => $patient->id,
                    'card_number' => '8000-1122-3344-5566',
                    'annual_limit' => 5000000,
                    'remaining_limit' => 5000000,
                    'valid_until' => now()->addYear(),
                    'status' => 'active',
                ]
            );
        }
    }
}