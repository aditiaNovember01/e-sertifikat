<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('whatsapp', 20)->nullable()->unique()->after('email');
            $table->timestamp('whatsapp_verified_at')->nullable()->after('email_verified_at');
        });

        Schema::table('registration_otps', function (Blueprint $table) {
            $table->string('whatsapp', 20)->after('email');
            $table->index('whatsapp');
        });
    }

    public function down(): void
    {
        Schema::table('registration_otps', function (Blueprint $table) {
            $table->dropIndex(['whatsapp']);
            $table->dropColumn('whatsapp');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['whatsapp']);
            $table->dropColumn(['whatsapp', 'whatsapp_verified_at']);
        });
    }
};
