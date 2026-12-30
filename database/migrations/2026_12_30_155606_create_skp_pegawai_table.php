<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('skp_pegawai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pegawai_id')->constrained('pegawai');
            $table->string('tahun_skp')->nullable();
            $table->string('predikat')->nullable();
            $table->string('nilai_kinerja')->nullable();
            $table->string('pejabat_penilai')->nullable();
            $table->string('nip_pejabat_penilai')->nullable();
            $table->string('jabatan_pejabat_penilai')->nullable();
            $table->string('pejabat_atasan_penilai')->nullable();
            $table->date('periode_mulai')->nullable();
            $table->date('periode_selesai')->nullable();
            $table->string('dokumen_skp_file')->nullable();
            $table->string('dokumen_periodik_file')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('skp_pegawai');
    }
};
