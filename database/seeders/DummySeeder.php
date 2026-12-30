<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DummySeeder extends Seeder
{
    public function run(): void
    {
        $satkerId = DB::table('satuan_kerja')->insertGetId([
            'nama' => 'Pengadilan Tinggi X',
            'kode_satker' => 'PT-X',
            'created_at' => now(),
        ]);

        $pegawaiId = DB::table('pegawai')->insertGetId([
            'nip' => '199001012010011001',
            'nama' => 'Budi Santoso',
            'satuan_kerja_id' => $satkerId,
            'status_pns' => 'PNS',
            'created_at' => now(),
        ]);

        DB::table('kamus_monitoring')->insert([
            'kode_kelompok' => 'K01',
            'nama_kelompok' => 'Data Dasar',
            'kode_sub' => 'S01',
            'nama_sub' => 'Kelengkapan SK',
            'created_at' => now(),
        ]);
    }
}
