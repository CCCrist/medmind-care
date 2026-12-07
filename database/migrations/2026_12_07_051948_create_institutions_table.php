<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('institutions', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('type', 30); // campus, corporate, healthcare
            $table->string('email_domain', 100)->nullable();
            $table->string('access_code', 50)->unique()->nullable();
            $table->integer('monthly_quota_per_user')->default(2);
            $table->integer('plan_price_per_user')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('institutions');
    }
};