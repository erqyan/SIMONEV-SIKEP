<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pensiun_pegawai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pegawai_id')->constrained('pegawai');
            $table->string('jenis')->nullable();
            $table->string('nomor_sk')->nullable();
            $table->string('pejabat_penanda_sk')->nullable();
            $table->string('tanggal_sk')->nullable();
            $table->string('tmt')->nullable();
            $table->text('alasan')->nullable();
            $table->string('pejabat_penetap')->nullable();
            $table->string('sk_pensiun_file')->nullable();
            $table->string('sk_lainnya_file')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pensiun_pegawai');
    }
};
