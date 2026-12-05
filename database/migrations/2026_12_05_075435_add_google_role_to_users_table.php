<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Google OAuth
            $table->string('google_id')->nullable()->unique()->after('email');
            $table->string('avatar')->nullable()->after('google_id');
            // Role: admin | customer
            $table->enum('role', ['admin', 'customer'])->default('customer')->after('avatar');
            // Status: admin bisa nonaktifkan akun
            $table->boolean('is_active')->default(true)->after('role');
            // Password boleh null (login via Google saja)
            $table->string('password')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['google_id', 'avatar', 'role', 'is_active']);
            $table->string('password')->nullable(false)->change();
        });
    }
};
