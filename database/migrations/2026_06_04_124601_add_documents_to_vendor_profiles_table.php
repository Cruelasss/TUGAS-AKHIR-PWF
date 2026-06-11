<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vendor_profiles', function (Blueprint $table) {
            $table->string('ktp_path')->nullable();
            $table->string('ktp_selfie_path')->nullable();
            $table->string('skck_path')->nullable();
            $table->string('domicile_path')->nullable();
            $table->string('kk_path')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('vendor_profiles', function (Blueprint $table) {
            $table->dropColumn(['ktp_path', 'ktp_selfie_path', 'skck_path', 'domicile_path', 'kk_path']);
        });
    }
};
