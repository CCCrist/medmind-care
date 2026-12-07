<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('consultations', function (Blueprint $table) {
            $table->string('payment_status', 20)->default('paid')->after('amount_charged'); // unpaid, paid, expired
            $table->string('payment_reference', 100)->nullable()->after('payment_status');
            $table->timestamp('paid_at')->nullable()->after('payment_reference');
            $table->timestamp('reminder_sent_at')->nullable()->after('scheduled_at');
        });
    }

    public function down(): void
    {
        Schema::table('consultations', function (Blueprint $table) {
            $table->dropColumn(['payment_status', 'payment_reference', 'paid_at', 'reminder_sent_at']);
        });
    }
};