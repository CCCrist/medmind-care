<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 1. Master Apotek Mitra
        Schema::create('pharmacies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('license_number', 100)->unique(); // Nomor SIA (Surat Izin Apotek)
            $table->string('city', 100);
            $table->text('address');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 2. Katalog Obat Formularium
        Schema::create('medicines', function (Blueprint $table) {
            $table->id();
            $table->string('sku', 50)->unique();
            $table->string('name');
            $table->string('generic_name')->nullable();
            $table->string('category', 50)->default('prescription'); // otc, prescription, psychotropic
            $table->string('unit', 30)->default('strip'); // strip, botol, kapsul, box
            $table->unsignedInteger('base_price')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 3. Pesanan Resep Digital ke Apotek (E-Pharmacy Order)
        Schema::create('prescription_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consultation_id')->constrained('consultations')->cascadeOnDelete();
            $table->foreignId('patient_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('pharmacy_id')->nullable()->constrained('pharmacies')->nullOnDelete();
            $table->string('rx_code', 50)->unique(); // Token unik anti-penebusan ganda (misal: RX-2026-XXXX)
            $table->string('status', 30)->default('pending_pharmacy'); // pending_pharmacy, preparing, dispatched, completed, cancelled
            $table->unsignedInteger('total_medicine_cost')->default(0);
            $table->unsignedInteger('covered_by_insurance')->default(0);
            $table->unsignedInteger('patient_copay')->default(0);
            $table->timestamp('dispensed_at')->nullable();
            $table->timestamps();
        });

        // 4. Rincian Item Obat dalam Pesanan Resep
        Schema::create('prescription_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prescription_order_id')->constrained('prescription_orders')->cascadeOnDelete();
            $table->foreignId('medicine_id')->nullable()->constrained('medicines')->nullOnDelete();
            $table->string('medicine_name');
            $table->string('dosage', 100); // misal: "3x1 sesudah makan"
            $table->unsignedInteger('quantity')->default(1);
            $table->unsignedInteger('unit_price')->default(0);
            $table->timestamps();
        });

        // 5. Master Penyedia Asuransi / TPA / BPJS
        Schema::create('insurance_providers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code', 50)->unique(); // ADMEDIKA, ALLIANZ, PRUDENTIAL, BPJS
            $table->string('type', 30)->default('private_insurance'); // private_insurance, tpa, bpjs
            $table->string('api_endpoint')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 6. Polis Asuransi Aktif Milik Pasien
        Schema::create('patient_policies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('insurance_provider_id')->constrained('insurance_providers')->cascadeOnDelete();
            $table->string('policy_number', 100);
            $table->string('card_number', 100)->nullable();
            $table->unsignedBigInteger('annual_limit')->default(5000000);
            $table->unsignedBigInteger('remaining_limit')->default(5000000);
            $table->date('valid_until');
            $table->string('status', 20)->default('active'); // active, suspended, expired
            $table->timestamps();

            $table->unique(['insurance_provider_id', 'policy_number']);
        });

        // 7. Pengajuan & Verifikasi Klaim Cashless (E-Claim)
        Schema::create('insurance_claims', function (Blueprint $table) {
            $table->id();
            $table->string('claim_number', 50)->unique(); // CLM-2026-XXXX
            $table->foreignId('consultation_id')->constrained('consultations')->cascadeOnDelete();
            $table->foreignId('prescription_order_id')->nullable()->constrained('prescription_orders')->nullOnDelete();
            $table->foreignId('patient_policy_id')->constrained('patient_policies')->cascadeOnDelete();
            $table->string('icd10_code', 20)->nullable(); // Kode diagnosis standar (misal: J06.9, F41.1)
            $table->unsignedInteger('claimed_amount')->default(0);
            $table->unsignedInteger('approved_amount')->default(0);
            $table->string('status', 30)->default('submitted'); // submitted, under_review, approved, partial_approved, rejected, settled
            $table->text('verifier_notes')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('insurance_claims');
        Schema::dropIfExists('patient_policies');
        Schema::dropIfExists('insurance_providers');
        Schema::dropIfExists('prescription_order_items');
        Schema::dropIfExists('prescription_orders');
        Schema::dropIfExists('medicines');
        Schema::dropIfExists('pharmacies');
    }
};