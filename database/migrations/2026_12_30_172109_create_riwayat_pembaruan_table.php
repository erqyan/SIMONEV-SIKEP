<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_pembaruan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pegawai_id')->nullable();
            $table->string('pegawai_nama')->nullable();
            $table->string('modul')->nullable();
            $table->string('aksi')->nullable(); // Tambah/Ubah/Hapus
            $table->text('nilai_lama')->nullable();
            $table->text('nilai_baru')->nullable();
            $table->string('dokumen')->nullable();
            $table->string('petugas')->nullable();
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_pembaruan');
    }
};
