<?php

namespace App\Services;

use App\Models\User;

class BillingResolverService
{
    /**
     * Tentukan skema tarif berdasarkan segmen B2C/B2B pasien
     * dan potong kuota bulanan jika menggunakan subsidi institusi.
     */
    public function resolveAndConsumeQuota(User $patient, string $category): array
    {
        $institution = $patient->institution;

        // 1. Cek apakah pasien terikat institusi aktif (Kampus / Perusahaan)
        if ($institution && $institution->is_active) {
            $monthlyQuota = (int) $institution->monthly_quota_per_user;
            $quotaUsed = (int) $patient->quota_used_this_month;

            // Jika kuota bulanan masih tersedia -> Rp0 (b2b_subsidized)
            if ($quotaUsed < $monthlyQuota) {
                $patient->increment('quota_used_this_month');

                return [
                    'billing_type' => 'b2b_subsidized',
                    'amount_charged' => 0,
                ];
            }
        }

        // 2. Jika segmen mahasiswa (b2b_student) namun kuota habis / tanpa subsidi -> Student Pricing
        if ($patient->segment === 'b2b_student') {
            return [
                'billing_type' => 'student_pricing',
                'amount_charged' => 45000,
            ];
        }

        // 3. Tarif Reguler B2C (Dokter Umum Rp25.000, Psikolog Klinis Rp120.000)
        $regularFee = $category === 'psychological' ? 120000 : 25000;

        return [
            'billing_type' => 'b2c_regular',
            'amount_charged' => $regularFee,
        ];
    }
}