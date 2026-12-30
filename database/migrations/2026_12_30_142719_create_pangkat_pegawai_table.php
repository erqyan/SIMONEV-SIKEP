<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pangkat_pegawai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pegawai_id')->constrained('pegawai');
            $table->string('nomor_sk')->nullable();
            $table->string('jenis_pangkat')->nullable();
            $table->string('nomor_persetujuan')->nullable();
            $table->string('tanggal_persetujuan_teknis')->nullable();
            $table->string('tingkat_pendidikan')->nullable();
            $table->string('tmt_golongan')->nullable();
            $table->string('golongan_ruang')->nullable();
            $table->string('masa_kerja_tahun')->nullable();
            $table->string('masa_kerja_bulan')->nullable();
            $table->string('tanggal_sk_pangkat')->nullable();
            $table->string('gaji_pokok')->nullable();
            $table->string('jabatan_penanda')->nullable();
            $table->string('sk_pangkat_file')->nullable();
            $table->string('dok_persetujuan_teknis_file')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pangkat_pegawai');
    }
};
