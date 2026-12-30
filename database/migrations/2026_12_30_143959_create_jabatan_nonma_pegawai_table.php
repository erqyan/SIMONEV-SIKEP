<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jabatan_nonma_pegawai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pegawai_id')->constrained('pegawai');
            $table->string('jenis_instansi')->nullable();
            $table->string('nama_instansi')->nullable();
            $table->string('unit_kerja_nonma')->nullable();
            $table->text('alamat_instansi')->nullable();
            $table->string('jabatan_nonma')->nullable();
            $table->string('tingkat_jabatan_nonma')->nullable();
            $table->string('status_kepegawaian_nonma')->nullable();
            $table->string('tmt_mulai_nonma')->nullable();
            $table->string('tmt_selesai_nonma')->nullable();
            $table->string('lama_menjabat_nonma')->nullable();
            $table->string('nomor_sk_nonma')->nullable();
            $table->string('tanggal_sk_nonma')->nullable();
            $table->string('pejabat_penanda_nonma')->nullable();
            $table->string('tmt_sk_nonma')->nullable();
            $table->string('sk_pelepasan_file')->nullable();
            $table->string('sk_lainnya_file')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jabatan_nonma_pegawai');
    }
};
