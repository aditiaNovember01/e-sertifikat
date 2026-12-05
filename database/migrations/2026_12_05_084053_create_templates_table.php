<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // null = milik admin/publik
            $table->string('name');
            $table->string('background_path');             // path file gambar latar
            $table->json('text_elements');                 // array konfigurasi elemen teks
            $table->boolean('is_public')->default(false);  // template publik (admin)
            $table->foreignId('cloned_from')->nullable()->references('id')->on('templates')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('templates');
    }
};
