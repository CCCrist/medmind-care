<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('consultations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('triage_id')->unique()->constrained('triage_assessments')->cascadeOnDelete();
            $table->foreignId('patient_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('practitioner_id')->constrained('users')->cascadeOnDelete();
            $table->string('billing_type', 30); // b2c_regular, student_pricing, b2b_subsidized
            $table->integer('amount_charged')->default(0);
            $table->string('status', 30)->default('waiting'); // waiting, in_progress, completed, cancelled
            $table->string('meeting_room_url')->nullable();
            $table->text('clinical_recommendation')->nullable();
            $table->text('prescription_notes')->nullable();
            $table->string('follow_up_action', 50)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultations');
    }
};