<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SimonevWebController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\AlamatController;
use App\Http\Controllers\KartuController;
use App\Http\Controllers\PasanganController;
use App\Http\Controllers\AnakController;
use App\Http\Controllers\OrangTuaController;
use App\Http\Controllers\SaudaraController;
use App\Http\Controllers\NipController;
use App\Http\Controllers\PerubahanNamaController;
use App\Http\Controllers\CpnsController;
use App\Http\Controllers\PnsController;
use App\Http\Controllers\PangkatController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\KgbController;
use App\Http\Controllers\PpnController;
use App\Http\Controllers\PensiunController;
use App\Http\Controllers\PendidikanController;
use App\Http\Controllers\PengembanganKompetensiController;
use App\Http\Controllers\TugasBelajarController;
use App\Http\Controllers\PelatihanController;
use App\Http\Controllers\SertifikasiController;
use App\Http\Controllers\SkpController;
use App\Http\Controllers\PenghargaanController;
use App\Http\Controllers\LhkpController;
use App\Http\Controllers\CutiIjinController;

// Halaman Utama & Autentikasi
Route::get('/', [SimonevWebController::class, 'index'])->name('home');

Route::get('/login', [SimonevWebController::class, 'login'])->name('login');
Route::post('/login', [SimonevWebController::class, 'authenticate'])->name('login.post');
Route::get('/role-switch/{role}', [SimonevWebController::class, 'switchRole'])->name('role.switch');

// Semua route selain login memerlukan login terlebih dahulu
Route::middleware(['auth.app'])->group(function () {
    // Dashboard Eksekutif KPI (default setelah login)
    Route::get('/dashboard', [SimonevWebController::class, 'dashboard'])->name('dashboard');

    // Master Data Pegawai
    Route::get('/pegawai', [PegawaiController::class, 'index'])->name('pegawai.index');
    Route::post('/pegawai', [PegawaiController::class, 'store'])->name('pegawai.store');
    Route::get('/pegawai-data', [PegawaiController::class, 'indexData']);
    Route::post('/pegawai-data', [PegawaiController::class, 'storeData']);
    Route::delete('/pegawai-data/{id}', [PegawaiController::class, 'destroyData']);
    Route::put('/pegawai/{id}', [PegawaiController::class, 'update'])->name('pegawai.update');
    Route::delete('/pegawai/{id}', [PegawaiController::class, 'destroy'])->name('pegawai.destroy');
    Route::get('/pegawai/{id}', [SimonevWebController::class, 'showPegawai'])->name('pegawai.show');

    Route::get('/alamat-data', [AlamatController::class, 'indexData']);
    Route::post('/alamat', [AlamatController::class, 'store']);
    Route::put('/alamat/{alamat}', [AlamatController::class, 'store']);
    Route::delete('/alamat/{alamat}', [AlamatController::class, 'destroy']);

    Route::get('/kartu-data', [KartuController::class, 'indexData']);
    Route::post('/kartu', [KartuController::class, 'store']);
    Route::post('/kartu/{kartu}', [KartuController::class, 'store']); // update via POST+_method
    Route::delete('/kartu/{kartu}', [KartuController::class, 'destroy']);

    Route::get('/pasangan-data', [PasanganController::class, 'indexData']);
    Route::post('/pasangan', [PasanganController::class, 'store']);
    Route::delete('/pasangan/{pasangan}', [PasanganController::class, 'destroy']);

    Route::get('/anak-data', [AnakController::class, 'indexData']);
    Route::post('/anak', [AnakController::class, 'store']);
    Route::delete('/anak/{anak}', [AnakController::class, 'destroy']);

    Route::get('/ortu-data', [OrangTuaController::class, 'indexData']);
    Route::post('/ortu', [OrangTuaController::class, 'store']);
    Route::delete('/ortu/{ortu}', [OrangTuaController::class, 'destroy']);

    Route::get('/saudara-data', [SaudaraController::class, 'indexData']);
    Route::post('/saudara', [SaudaraController::class, 'store']);
    Route::delete('/saudara/{saudara}', [SaudaraController::class, 'destroy']);

    Route::get('/nip-data', [NipController::class, 'indexData']);
    Route::post('/nip', [NipController::class, 'store']);
    Route::delete('/nip/{nip}', [NipController::class, 'destroy']);

    Route::get('/perubahan-nama-data', [PerubahanNamaController::class, 'indexData']);
    Route::post('/perubahan-nama', [PerubahanNamaController::class, 'store']);
    Route::delete('/perubahan-nama/{perubahan_nama}', [PerubahanNamaController::class, 'destroy']);

    Route::get('/cpns-data', [CpnsController::class, 'indexData']);
    Route::post('/cpns', [CpnsController::class, 'store']);
    Route::delete('/cpns/{cpns}', [CpnsController::class, 'destroy']);

    Route::get('/pns-data', [PnsController::class, 'indexData']);
    Route::post('/pns', [PnsController::class, 'store']);
    Route::delete('/pns/{pns}', [PnsController::class, 'destroy']);

    Route::get('/pangkat-data', [PangkatController::class, 'indexData']);
    Route::post('/pangkat', [PangkatController::class, 'store']);
    Route::delete('/pangkat/{pangkat}', [PangkatController::class, 'destroy']);

    Route::get('/jabatan-data', [JabatanController::class, 'indexData']);
    Route::post('/jabatan', [JabatanController::class, 'store']);
    Route::delete('/jabatan/{jabatan}', [JabatanController::class, 'destroy']);

    Route::get('/kgb-data', [KgbController::class, 'indexData']);
    Route::post('/kgb', [KgbController::class, 'store']);
    Route::delete('/kgb/{kgb}', [KgbController::class, 'destroy']);

    Route::get('/ppn-data', [PpnController::class, 'indexData']);
    Route::post('/ppn', [PpnController::class, 'store']);
    Route::delete('/ppn/{ppn}', [PpnController::class, 'destroy']);

    Route::get('/pensiun-data', [PensiunController::class, 'indexData']);
    Route::post('/pensiun', [PensiunController::class, 'store']);
    Route::delete('/pensiun/{pensiun}', [PensiunController::class, 'destroy']);

    Route::get('/pendidikan-data', [PendidikanController::class, 'indexData']);
    Route::post('/pendidikan', [PendidikanController::class, 'store']);
    Route::delete('/pendidikan/{pendidikan}', [PendidikanController::class, 'destroy']);

    Route::get('/pengembangan-kompetensi-data', [PengembanganKompetensiController::class, 'indexData']);
    Route::post('/pengembangan-kompetensi', [PengembanganKompetensiController::class, 'store']);
    Route::delete('/pengembangan-kompetensi/{id}', [PengembanganKompetensiController::class, 'destroy']);

    Route::get('/tugas-belajar-data', [TugasBelajarController::class, 'indexData']);
    Route::post('/tugas-belajar', [TugasBelajarController::class, 'store']);
    Route::delete('/tugas-belajar/{id}', [TugasBelajarController::class, 'destroy']);

    Route::get('/pelatihan-data', [PelatihanController::class, 'indexData']);
    Route::post('/pelatihan', [PelatihanController::class, 'store']);
    Route::delete('/pelatihan/{id}', [PelatihanController::class, 'destroy']);

    Route::get('/sertifikasi-data', [SertifikasiController::class, 'indexData']);
    Route::post('/sertifikasi', [SertifikasiController::class, 'store']);
    Route::delete('/sertifikasi/{id}', [SertifikasiController::class, 'destroy']);

    Route::get('/skp-data', [SkpController::class, 'indexData']);
    Route::post('/skp', [SkpController::class, 'store']);
    Route::delete('/skp/{id}', [SkpController::class, 'destroy']);

    Route::get('/penghargaan-data', [PenghargaanController::class, 'indexData']);
    Route::post('/penghargaan', [PenghargaanController::class, 'store']);
    Route::delete('/penghargaan/{id}', [PenghargaanController::class, 'destroy']);

    Route::get('/lhkp-data', [LhkpController::class, 'indexData']);
    Route::post('/lhkp', [LhkpController::class, 'store']);
    Route::delete('/lhkp/{id}', [LhkpController::class, 'destroy']);

    Route::get('/cuti-ijin-data', [CutiIjinController::class, 'indexData']);
    Route::post('/cuti-ijin', [CutiIjinController::class, 'store']);
    Route::delete('/cuti-ijin/{id}', [CutiIjinController::class, 'destroy']);

    // Pelaksanaan Monitoring SIKEP (Form Checklist)
    Route::get('/monitoring', [SimonevWebController::class, 'monitoring'])->name('monitoring.index');
    Route::get('/monitoring/{id}', [SimonevWebController::class, 'showMonitoring'])->name('monitoring.show');

    // Manajemen Temuan & Tindak Lanjut
    Route::get('/temuan', [SimonevWebController::class, 'temuan'])->name('temuan.index');
    Route::get('/temuan/{id}', [SimonevWebController::class, 'showTemuan'])->name('temuan.show');

    // Riwayat Pembaruan Data & Audit Trail
    Route::get('/pembaruan-data', [SimonevWebController::class, 'pembaruan'])->name('pembaruan.index');
    Route::get('/pembaruan-data/export', [SimonevWebController::class, 'exportPembaruan'])->name('pembaruan.export');
    Route::get('/pembaruan-data/cetak', [SimonevWebController::class, 'cetakPembaruan'])->name('pembaruan.cetak');

    // Ruang Verifikasi & Approval Pimpinan
    Route::get('/verifikasi', [SimonevWebController::class, 'verifikasi'])->name('verifikasi.index');

    // Rekapitulasi Matriks Capaian
    Route::get('/rekapitulasi', [SimonevWebController::class, 'rekapitulasi'])->name('rekapitulasi.index');

    // Pusat Generator Laporan Monev Resmi (PDF / Excel)
    Route::get('/laporan', [SimonevWebController::class, 'laporan'])->name('laporan.index');

    // Master Kamus Monitoring (5 Kelompok & 35 Subkelompok)
    Route::get('/kamus-monitoring', [SimonevWebController::class, 'kamus'])->name('kamus.index');

    // Pengguna & Role Akses
    Route::get('/pengguna', [SimonevWebController::class, 'pengguna'])->name('pengguna.index');

    // Pengaturan Satker & Periode
    Route::get('/pengaturan', [SimonevWebController::class, 'pengaturan'])->name('pengaturan.index');
});
