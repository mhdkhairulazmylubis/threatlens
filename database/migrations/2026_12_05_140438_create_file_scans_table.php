<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('file_scans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('file_name');
            $table->string('file_path')->nullable();
            $table->string('file_hash', 64)->nullable();

            $table->unsignedBigInteger('file_size')->default(0);
            $table->string('mime_type')->nullable();

            $table->string('status')->default('pending');

            $table->unsignedInteger('malicious')->default(0);
            $table->unsignedInteger('suspicious')->default(0);
            $table->unsignedInteger('harmless')->default(0);
            $table->unsignedInteger('undetected')->default(0);

            $table->string('risk_level')->nullable();

            $table->string('analysis_id')->nullable();
            $table->json('raw_result')->nullable();

            $table->text('error_message')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'created_at']);
            $table->index('file_hash');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('file_scans');
    }
};
