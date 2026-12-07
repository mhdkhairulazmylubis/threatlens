<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('url_scans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->text('url');

            $table->string('analysis_id')->nullable();

            $table->string('status')->default('pending');

            $table->unsignedInteger('malicious')->default(0);
            $table->unsignedInteger('suspicious')->default(0);
            $table->unsignedInteger('harmless')->default(0);
            $table->unsignedInteger('undetected')->default(0);

            $table->string('risk_level')->nullable();

            $table->json('raw_result')->nullable();

            $table->text('error_message')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('url_scans');
    }
};
