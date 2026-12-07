<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('triage_assessments', function (Blueprint $table) {
            $table->boolean('is_released_to_patient')->default(false)->after('ai_soap_summary');
            $table->timestamp('released_at')->nullable()->after('is_released_to_patient');
        });
    }

    public function down(): void
    {
        Schema::table('triage_assessments', function (Blueprint $table) {
            $table->dropColumn(['is_released_to_patient', 'released_at']);
        });
    }
};