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
        Schema::create('nip_pegawai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pegawai_id')->constrained('pegawai');
            $table->string('nip_baru');
            $table->string('tanggal_sk')->nullable();
            $table->string('jenis_nip');
            $table->text('alasan_perubahan')->nullable();
            $table->string('no_sk')->nullable();
            $table->string('tmt_nip_baru')->nullable();
            $table->string('sk_file')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nip_pegawai');
    }
};
