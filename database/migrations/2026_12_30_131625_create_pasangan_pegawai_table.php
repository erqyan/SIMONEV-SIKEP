<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pasangan_pegawai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pegawai_id')->constrained('pegawai');
            $table->string('tanggal_menikah')->nullable();
            $table->string('pekerjaan')->nullable();
            $table->string('jabatan')->nullable();
            $table->string('instansi')->nullable();
            $table->string('alamat_kantor')->nullable();
            $table->string('nama');
            $table->string('nomor_kartu_suami')->nullable();
            $table->string('pasangan_ke')->nullable();
            $table->string('status_perkawinan')->nullable();
            $table->string('masih_hidup')->nullable();
            $table->string('berhak_tunjangan')->nullable();
            $table->string('buku_nikah')->nullable();
            $table->string('ktp_pasangan')->nullable();
            $table->string('foto_pasangan')->nullable();
            $table->string('tempat_lahir')->nullable();
            $table->string('tanggal_lahir')->nullable();
            $table->string('no_hp')->nullable();
            $table->string('nik')->nullable();
            $table->string('agama')->nullable();
            $table->string('pendidikan_terakhir')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pasangan_pegawai');
    }
};
