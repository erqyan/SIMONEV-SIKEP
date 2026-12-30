<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kgb_pegawai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pegawai_id')->constrained('pegawai');
            $table->string('jenis_kgb')->nullable();
            $table->string('nomor_sk_kgb')->nullable();
            $table->string('tanggal_sk_kgb')->nullable();
            $table->string('nomor_pertek_bkn')->nullable();
            $table->string('tanggal_pertek_bkn')->nullable();
            $table->string('tmt_kgb')->nullable();
            $table->string('masa_kerja_tahun')->nullable();
            $table->string('masa_kerja_bulan')->nullable();
            $table->string('golongan_ruang')->nullable();
            $table->string('gaji_pokok')->nullable();
            $table->string('peraturan')->nullable();
            $table->string('besaran_gaji')->nullable();
            $table->string('sk_kgb_file')->nullable();
            $table->string('pertek_bkn_file')->nullable();
            $table->string('sk_lainnya_file')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kgb_pegawai');
    }
};
