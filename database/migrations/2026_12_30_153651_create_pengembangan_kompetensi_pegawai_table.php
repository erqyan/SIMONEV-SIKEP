<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengembangan_kompetensi_pegawai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pegawai_id')->constrained('pegawai');
            $table->string('jenis_kegiatan')->nullable();
            $table->text('uraian')->nullable();
            $table->string('tahun')->nullable();
            $table->string('status')->nullable();
            $table->string('bukti_dokumen_file')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengembangan_kompetensi_pegawai');
    }
};
