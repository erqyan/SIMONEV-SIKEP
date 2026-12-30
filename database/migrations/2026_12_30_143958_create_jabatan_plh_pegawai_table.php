<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jabatan_plh_pegawai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pegawai_id')->constrained('pegawai');
            $table->string('jenis_jabatan_plh')->nullable();
            $table->string('jabatan_dipangku')->nullable();
            $table->string('pejabat_diganti')->nullable();
            $table->string('nip_pejabat_diganti')->nullable();
            $table->string('tmt_mulai')->nullable();
            $table->string('tmt_selesai')->nullable();
            $table->string('lama_menjabat')->nullable();
            $table->string('nomor_sk_plh')->nullable();
            $table->string('tanggal_sk_plh')->nullable();
            $table->string('pejabat_penanda_plh')->nullable();
            $table->string('tmt_sk_plh')->nullable();
            $table->string('sk_lainnya_file')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jabatan_plh_pegawai');
    }
};
