<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pegawai', function (Blueprint $table) {
            $table->string('email')->nullable()->after('status_pns');
            $table->string('no_telp')->nullable()->after('email');
            $table->string('tempat_lahir')->nullable()->after('no_telp');
            $table->date('tanggal_lahir')->nullable()->after('tempat_lahir');
        });
    }

    public function down(): void
    {
        Schema::table('pegawai', function (Blueprint $table) {
            $table->dropColumn(['email', 'no_telp', 'tempat_lahir', 'tanggal_lahir']);
        });
    }
};
