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
        Schema::create('satuan_kerja', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('kode_satker');
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('petugas');
            $table->foreignId('satuan_kerja_id')->nullable()->constrained('satuan_kerja');
        });

        Schema::create('pegawai', function (Blueprint $table) {
            $table->id();
            $table->string('nip')->unique();
            $table->string('nama');
            $table->string('gelar_depan')->nullable();
            $table->string('gelar_belakang')->nullable();
            $table->foreignId('satuan_kerja_id')->constrained('satuan_kerja');
            $table->string('status_pns');
            $table->timestamps();
        });

        Schema::create('riwayat_cpns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pegawai_id')->constrained('pegawai');
            $table->string('no_sk');
            $table->date('tmt');
            $table->string('e_doc_sk')->nullable();
            $table->timestamps();
        });

        Schema::create('riwayat_pns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pegawai_id')->constrained('pegawai');
            $table->string('no_sk');
            $table->date('tmt');
            $table->string('jenis_mutasi');
            $table->string('e_doc_sk')->nullable();
            $table->string('spmt')->nullable();
            $table->timestamps();
        });

        Schema::create('riwayat_pangkat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pegawai_id')->constrained('pegawai');
            $table->string('pangkat_golongan');
            $table->string('no_sk');
            $table->date('tmt');
            $table->string('e_doc_sk')->nullable();
            $table->timestamps();
        });

        Schema::create('riwayat_jabatan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pegawai_id')->constrained('pegawai');
            $table->string('nama_jabatan');
            $table->string('eselon')->nullable();
            $table->string('no_sk');
            $table->date('tmt');
            $table->string('e_doc_sk')->nullable();
            $table->timestamps();
        });

        Schema::create('kamus_monitoring', function (Blueprint $table) {
            $table->id();
            $table->string('kode_kelompok');
            $table->string('nama_kelompok');
            $table->string('kode_sub');
            $table->string('nama_sub');
            $table->timestamps();
        });

        Schema::create('monitoring_checklist', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pegawai_id')->constrained('pegawai');
            $table->foreignId('kamus_id')->constrained('kamus_monitoring');
            $table->string('status_validasi');
            $table->text('catatan')->nullable();
            $table->foreignId('reviewer_id')->nullable()->constrained('users');
            $table->timestamp('tanggal_verifikasi')->nullable();
            $table->timestamps();
        });

        Schema::create('temuan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('monitoring_id')->constrained('monitoring_checklist');
            $table->text('deskripsi');
            $table->string('tingkat_resiko');
            $table->string('status_penyelesaian');
            $table->timestamps();
        });

        Schema::create('tindak_lanjut', function (Blueprint $table) {
            $table->id();
            $table->foreignId('temuan_id')->constrained('temuan');
            $table->text('deskripsi');
            $table->string('e_doc_bukti')->nullable();
            $table->string('status_approval');
            $table->timestamp('tanggal_approval')->nullable();
            $table->timestamps();
        });

        Schema::create('audit_trail', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->string('aksi');
            $table->string('model_type');
            $table->unsignedBigInteger('model_id');
            $table->json('data_lama')->nullable();
            $table->json('data_baru')->nullable();
            $table->string('ip_address')->nullable();
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_trail');
        Schema::dropIfExists('tindak_lanjut');
        Schema::dropIfExists('temuan');
        Schema::dropIfExists('monitoring_checklist');
        Schema::dropIfExists('kamus_monitoring');
        Schema::dropIfExists('riwayat_jabatan');
        Schema::dropIfExists('riwayat_pangkat');
        Schema::dropIfExists('riwayat_pns');
        Schema::dropIfExists('riwayat_cpns');
        Schema::dropIfExists('pegawai');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'satuan_kerja_id']);
        });
        Schema::dropIfExists('satuan_kerja');
    }
};
