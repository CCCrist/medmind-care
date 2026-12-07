<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('triage_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('users')->cascadeOnDelete();
            $table->string('category', 20); // medical, psychological
            $table->jsonb('raw_answers');
            $table->integer('total_score');
            $table->string('severity_level', 30);
            $table->jsonb('probability_json');
            $table->boolean('is_red_flag')->default(false);
            $table->text('ai_soap_summary')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('triage_assessments');
    }
};