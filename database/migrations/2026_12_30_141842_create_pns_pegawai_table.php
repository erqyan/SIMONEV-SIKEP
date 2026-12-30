<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pns_pegawai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pegawai_id')->constrained('pegawai');
            $table->string('jenis_nip')->nullable();
            $table->string('nip')->nullable();
            $table->string('tahun')->nullable();
            $table->string('tmt')->nullable();
            $table->string('status')->nullable();
            $table->string('kelompok_jabatan')->nullable();
            $table->string('lokasi')->nullable();
            $table->string('unit_kerja')->nullable();
            $table->string('jabatan')->nullable();
            $table->string('pejabat_sk')->nullable();
            $table->string('nomor_sk_pns')->nullable();
            $table->string('nomor_persetujuan_teknis')->nullable();
            $table->string('tingkat_pendidikan')->nullable();
            $table->string('jenis_pangkat')->nullable();
            $table->string('golongan_pns')->nullable();
            $table->string('gaji_pokok')->nullable();
            $table->string('jabatan_ttd_sk')->nullable();
            $table->string('tanggal_sk_pns')->nullable();
            $table->string('masa_kerja')->nullable();
            $table->string('tanggal_persetujuan_teknis')->nullable();
            $table->string('tmt_spmt')->nullable();
            $table->string('nomor_spmt')->nullable();
            $table->string('tanggal_spmt')->nullable();
            $table->string('pejabat_spmt')->nullable();
            $table->string('tmt_sk')->nullable();
            $table->string('kppn')->nullable();
            $table->string('lokasi_taspen')->nullable();
            $table->string('sk_pns_file')->nullable();
            $table->string('dok_persetujuan_teknis_file')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pns_pegawai');
    }
};
