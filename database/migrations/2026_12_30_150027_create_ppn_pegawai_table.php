<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ppn_pegawai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pegawai_id')->constrained('pegawai');
            $table->string('jenis_keputusan')->nullable();
            $table->string('nomor_sk')->nullable();
            $table->string('tanggal_sk')->nullable();
            $table->string('tmt')->nullable();
            $table->string('jabatan_penanda')->nullable();
            $table->string('peraturan_gaji')->nullable();
            $table->string('gaji_pokok')->nullable();
            $table->string('pangkat_golongan')->nullable();
            $table->string('masa_kerja_tahun')->nullable();
            $table->string('masa_kerja_bulan')->nullable();
            $table->string('sk_file')->nullable();
            $table->string('sk_lainnya_file')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ppn_pegawai');
    }
};
