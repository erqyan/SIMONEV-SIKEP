<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tugas_belajar_pegawai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pegawai_id')->constrained('pegawai');
            $table->string('tipe')->nullable();
            $table->date('tanggal_pengajuan')->nullable();
            $table->string('tingkat_pendidikan')->nullable();
            $table->string('jurusan')->nullable();
            $table->string('perguruan_tinggi')->nullable();
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->string('jabatan_penandatangan_st')->nullable();
            $table->string('nomor_st_belajar')->nullable();
            $table->string('status')->nullable();
            $table->date('tanggal_st_belajar')->nullable();
            $table->string('dokumen_st_belajar_file')->nullable();
            $table->string('dokumen_makalah_file')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tugas_belajar_pegawai');
    }
};
