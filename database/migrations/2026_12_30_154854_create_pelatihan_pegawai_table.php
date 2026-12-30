<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pelatihan_pegawai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pegawai_id')->constrained('pegawai');
            $table->string('jalur_pelatihan')->nullable();
            $table->string('nama_pelatihan')->nullable();
            $table->string('instansi_penyelenggara')->nullable();
            $table->string('nomor_sertifikat')->nullable();
            $table->date('tanggal_sertifikat')->nullable();
            $table->string('jumlah_jam')->nullable();
            $table->string('tahun_pelatihan')->nullable();
            $table->string('tempat_pelaksanaan')->nullable();
            $table->string('biaya')->nullable();
            $table->string('dokumen_sertifikat_file')->nullable();
            $table->string('dokumen_surat_tugas_file')->nullable();
            $table->string('dokumen_lainnya_file')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pelatihan_pegawai');
    }
};
