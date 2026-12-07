<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('consultations', function (Blueprint $table) {
            $table->string('consultation_mode', 20)->default('on_demand')->after('status'); // on_demand, scheduled
            $table->timestamp('scheduled_at')->nullable()->after('consultation_mode');
        });
    }

    public function down(): void
    {
        Schema::table('consultations', function (Blueprint $table) {
            $table->dropColumn(['consultation_mode', 'scheduled_at']);
        });
    }
};