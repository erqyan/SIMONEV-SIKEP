<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RiwayatPembaruanSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('riwayat_pembaruan')->count() >= 5) {
            $this->command?->info('riwayat_pembaruan sudah ada data, skip dummy.');
            return;
        }
        DB::table('riwayat_pembaruan')->delete();

        $pegawai = DB::table('pegawai')->select('id','nama')->orderBy('id')->limit(8)->get();
        if ($pegawai->isEmpty()) {
            $this->command?->warn('Tidak ada pegawai untuk dummy riwayat.');
            return;
        }

        $now = now();
        $rows = [];
        $moduls = [
            ['modul' => 'Alamat', 'baru' => '{"jenis_alamat":"Domisili","alamat":"Jl. Contoh No. 1","kabupaten":"Yogyakarta","provinsi":"D.I Yogyakarta"}'],
            ['modul' => 'Kartu Identitas', 'baru' => '{"jenis_kartu":"KTP","no_kartu":"3400000000000001","keterangan":"Dummy"}'],
            ['modul' => 'Pendidikan', 'baru' => '{"tingkat_pendidikan":"S-1","nama_sekolah":"Universitas Contoh","tahun_lulus":"2015"}'],
            ['modul' => 'Pangkat', 'baru' => '{"golongan_ruang":"Penata (III/c)","tmt_golongan":"2024-04-01","nomor_sk":"SK-001/2024"}'],
            ['modul' => 'Jabatan', 'baru' => '{"jabatan":"Analis Kepegawaian","unit_kerja":"Pengadilan Negeri Yogyakarta","tmt_jabatan":"2024-01-01"}'],
            ['modul' => 'Pelatihan', 'baru' => '{"nama_pelatihan":"Diklat Manajemen","instansi_penyelenggara":"BPSDM","tahun_pelatihan":"2024"}'],
            ['modul' => 'SKP', 'baru' => '{"tahun_skp":"2025","predikat":"Sangat Baik","nilai_kinerja":"95"}'],
            ['modul' => 'Cuti/Ijin', 'baru' => '{"jenis_cuti_ijin":"Cuti Tahunan","tanggal_mulai":"2026-01-05","tanggal_selesai":"2026-01-07","jumlah_hari":"3"}'],
        ];

        foreach ($pegawai as $i => $p) {
            $m = $moduls[$i % count($moduls)];
            $t = $now->copy()->subMinutes(($i + 1) * 17);
            $rows[] = [
                'pegawai_id' => $p->id,
                'pegawai_nama' => $p->nama,
                'modul' => $m['modul'],
                'aksi' => 'Tambah',
                'nilai_lama' => null,
                'nilai_baru' => $m['baru'],
                'dokumen' => null,
                'petugas' => 'Administrator Satker',
                'created_at' => $t,
            ];
            // contoh ubah
            $rows[] = [
                'pegawai_id' => $p->id,
                'pegawai_nama' => $p->nama,
                'modul' => $m['modul'],
                'aksi' => 'Ubah',
                'nilai_lama' => $m['baru'],
                'nilai_baru' => str_replace('Contoh', 'Contoh Update', str_replace('2024', '2025', $m['baru'])),
                'dokumen' => null,
                'petugas' => 'Petugas Kepegawaian',
                'created_at' => $t->copy()->addMinutes(5),
            ];
        }

        DB::table('riwayat_pembaruan')->insert($rows);
        $this->command?->info('Dummy riwayat_pembaruan: '.count($rows).' baris.');
    }
}
