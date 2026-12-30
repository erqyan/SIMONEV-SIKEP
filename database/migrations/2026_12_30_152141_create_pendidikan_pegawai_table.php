<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendidikan_pegawai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pegawai_id')->constrained('pegawai');
            $table->string('flag_pendidikan')->nullable();
            $table->string('tingkat_pendidikan')->nullable();
            $table->string('tahun_lulus')->nullable();
            $table->string('negara')->nullable();
            $table->string('nama_sekolah')->nullable();
            $table->string('nomor_ijazah')->nullable();
            $table->string('nama_kepala')->nullable();
            $table->string('tanggal_ijazah')->nullable();
            $table->string('nomor_surat_gelar_bkn')->nullable();
            $table->string('tanggal_pencantuman_gelar')->nullable();
            $table->string('dokumen_ijazah_file')->nullable();
            $table->string('dokumen_gelar_file')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendidikan_pegawai');
    }
};
