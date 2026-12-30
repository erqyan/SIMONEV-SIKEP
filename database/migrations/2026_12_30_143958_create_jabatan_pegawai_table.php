<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jabatan_pegawai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pegawai_id')->constrained('pegawai');
            $table->string('jenis_jabatan')->nullable();
            $table->string('kelompok_jabatan')->nullable();
            $table->string('lokasi')->nullable();
            $table->string('unit_kerja')->nullable();
            $table->string('jabatan')->nullable();
            $table->string('pejabat_sk')->nullable();
            $table->string('tgl_pelantikan')->nullable();
            $table->string('nomor_sk')->nullable();
            $table->string('tanggal_sk')->nullable();
            $table->string('pejabat_penanda')->nullable();
            $table->string('tmt_sk')->nullable();
            $table->string('tmt_spmt')->nullable();
            $table->string('nomor_spmt')->nullable();
            $table->string('tanggal_spmt')->nullable();
            $table->string('pejabat_spmt')->nullable();
            $table->string('jenis_mutasi')->nullable();
            $table->string('tmt_jabatan')->nullable();
            $table->string('kppn')->nullable();
            $table->string('lokasi_taspen')->nullable();
            $table->string('pangkat_golongan')->nullable();
            $table->string('gaji_pokok')->nullable();
            $table->string('masa_kerja')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jabatan_pegawai');
    }
};
