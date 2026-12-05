<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('generation_jobs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('template_id')->nullable()->constrained()->nullOnDelete();
            $table->string('template_name');               // Snapshot nama template saat generate
            $table->enum('type', ['single', 'bulk']);
            $table->enum('status', ['pending', 'processing', 'done', 'partial', 'failed'])->default('pending');
            $table->unsignedInteger('total_count')->default(0);
            $table->unsignedInteger('success_count')->default(0);
            $table->unsignedInteger('failed_count')->default(0);
            $table->string('output_folder')->nullable();   // path folder hasil generate
            $table->string('output_zip')->nullable();      // path file ZIP
            $table->json('failed_names')->nullable();      // nama-nama yang gagal
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('generation_jobs');
    }
};
