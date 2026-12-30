<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sertifikasi_pegawai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pegawai_id')->constrained('pegawai');
            $table->string('jenis_sertifikasi')->nullable();
            $table->string('nama_sertifikasi')->nullable();
            $table->string('instansi_penyelenggara')->nullable();
            $table->string('nomor_sertifikat')->nullable();
            $table->date('tanggal_sertifikat')->nullable();
            $table->string('masa_berlaku_tahun')->nullable();
            $table->date('tanggal_berakhir')->nullable();
            $table->string('level_kualifikasi')->nullable();
            $table->string('dokumen_sertifikat_file')->nullable();
            $table->string('dokumen_kartu_file')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sertifikasi_pegawai');
    }
};
