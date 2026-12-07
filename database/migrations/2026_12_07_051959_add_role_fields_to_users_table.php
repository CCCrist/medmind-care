<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('institution_id')->nullable()->after('id')->constrained('institutions')->nullOnDelete();
            $table->string('role', 30)->default('patient')->after('password'); // patient, doctor, psychologist, institution_admin, super_admin
            $table->string('segment', 30)->default('b2c_general')->after('role'); // b2c_general, b2b_student, b2b_employee
            $table->integer('quota_used_this_month')->default(0)->after('segment');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['institution_id']);
            $table->dropColumn(['institution_id', 'role', 'segment', 'quota_used_this_month']);
        });
    }
};