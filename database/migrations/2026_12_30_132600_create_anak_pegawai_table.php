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
        Schema::create('anak_pegawai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pegawai_id')->constrained('pegawai');
            $table->string('hubungan_keluarga');
            $table->string('anak_ke')->nullable();
            $table->string('pekerjaan')->nullable();
            $table->string('nama');
            $table->string('berhak_tunjangan')->nullable();
            $table->string('status_perkawinan')->nullable();
            $table->string('masih_hidup')->nullable();
            $table->string('akta_lahir')->nullable();
            $table->string('tempat_lahir')->nullable();
            $table->string('tanggal_lahir')->nullable();
            $table->string('jenis_kelamin')->nullable();
            $table->string('agama')->nullable();
            $table->string('nik')->nullable();
            $table->string('pendidikan_terakhir')->nullable();
            $table->string('foto_anak')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('anak_pegawai');
    }
};
