<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('domain_scans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('domain');
            $table->string('ip_address')->nullable();
            $table->string('status')->default('pending');

            $table->unsignedInteger('malicious')->default(0);
            $table->unsignedInteger('suspicious')->default(0);
            $table->unsignedInteger('harmless')->default(0);
            $table->unsignedInteger('undetected')->default(0);

            $table->string('risk_level')->nullable();
            $table->json('dns_records')->nullable();
            $table->json('raw_result')->nullable();
            $table->text('error_message')->nullable();

            $table->timestamps();

            $table->index('domain');
            $table->index('risk_level');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('domain_scans');
    }
};