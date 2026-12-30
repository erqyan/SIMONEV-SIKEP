<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DataPegawaiJsonSeeder extends Seeder
{
    public function run(): void
    {
        $path = 'C:\\Users\\Regiana\\Downloads\\DATA PEGAWAI-20261230T175637Z-1-001\\DATA PEGAWAI\\data_pegawai.json';
        if (!file_exists($path)) {
            $this->command?->error("File tidak ditemukan: $path");
            return;
        }
        $json = json_decode(file_get_contents($path), true);
        $items = $json['data'] ?? [];
        if (!$items) {
            $this->command?->error('Data kosong');
            return;
        }

        DB::statement('PRAGMA foreign_keys=OFF;');
        $tables = [
            'riwayat_pembaruan','cuti_ijin_pegawai','lhkp_pegawai','penghargaan_pegawai','skp_pegawai','sertifikasi_pegawai',
            'pelatihan_pegawai','tugas_belajar_pegawai','pengembangan_kompetensi_pegawai','pendidikan_pegawai','pensiun_pegawai',
            'ppn_pegawai','kgb_pegawai','jabatan_nonma_pegawai','jabatan_plh_pegawai','jabatan_pegawai','pangkat_pegawai',
            'pns_pegawai','cpns_pegawai','perubahan_nama_pegawai','nip_pegawai','saudara_pegawai','orangtua_pegawai','anak_pegawai',
            'pasangan_pegawai','kartu_pegawai','alamat_pegawai','pegawai','users','satuan_kerja'
        ];
        foreach ($tables as $t) {
            DB::table($t)->delete();
        }

        $now = now();
        $satkerId = DB::table('satuan_kerja')->insertGetId([
            'nama' => 'Pengadilan Negeri Yogyakarta',
            'kode_satker' => 'PN-YK',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('users')->insert([
            ['name' => 'Administrator Satker', 'email' => 'admin@pnyogyakarta.go.id', 'password' => Hash::make('password'), 'role' => 'admin', 'satuan_kerja_id' => $satkerId, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Petugas Kepegawaian', 'email' => 'petugas@pnyogyakarta.go.id', 'password' => Hash::make('password'), 'role' => 'petugas', 'satuan_kerja_id' => $satkerId, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Reviewer/Pimpinan', 'email' => 'reviewer@pnyogyakarta.go.id', 'password' => Hash::make('password'), 'role' => 'reviewer', 'satuan_kerja_id' => $satkerId, 'created_at' => $now, 'updated_at' => $now],
        ]);

        $countPeg = 0; $countAlamat = 0; $countPas = 0; $countAnak = 0; $countPend = 0; $countPangkat = 0; $countJab = 0; $countPel = 0; $countPeng = 0;
        foreach ($items as $it) {
            $kv = $it['ringkasan_kv'] ?? [];
            $namaRaw = trim((string)($kv['Nama Lengkap'] ?? ''));
            if ($namaRaw === '') continue;
            [$gelarDepan, $nama, $gelarBelakang] = $this->parseNama($namaRaw);
            $nip = $this->clean((string)($kv['NIP'] ?? ''));
            if ($nip === '') $nip = $this->nipFromFile((string)($it['file'] ?? ''));
            if ($nip === '') $nip = 'TMP-' . str_pad((string)($countPeg + 1), 4, '0', STR_PAD_LEFT);

            $ttl = (string)($kv['Tempat lahir / tanggal lahir'] ?? '');
            [$tempatLahir, $tanggalLahir] = $this->parseTtl($ttl);
            $jabatan = $this->clean((string)($kv['Jabatan'] ?? ''));
            $statusPns = $this->inferStatus($jabatan, $nip);

            $existingId = DB::table('pegawai')->where('nip', $nip)->value('id');
            if ($existingId) {
                // NIP duplikat di sumber JSON: buat NIP unik agar tetap masuk
                $nip = $nip . '-DUP-' . ($countPeg + 1);
            }
            $pegawaiId = DB::table('pegawai')->insertGetId([
                'nip' => $nip,
                'nama' => $nama ?: $namaRaw,
                'gelar_depan' => $gelarDepan,
                'gelar_belakang' => $gelarBelakang,
                'satuan_kerja_id' => $satkerId,
                'status_pns' => $statusPns,
                'email' => null,
                'no_telp' => null,
                'tempat_lahir' => $tempatLahir,
                'tanggal_lahir' => $tanggalLahir,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $countPeg++;

            $jalan = $this->clean((string)($kv['Alamat Rumah - a. Jalan'] ?? $kv['Alamat Rumah'] ?? ''));
            $kel = $this->clean((string)($kv['b. Kelurahan/Desa'] ?? ''));
            $kec = $this->clean((string)($kv['c. Kecamatan'] ?? ''));
            $kab = $this->clean((string)($kv['d. Kabupaten/Kota'] ?? ''));
            $prov = $this->clean((string)($kv['e. Propinsi'] ?? $kv['e. Provinsi'] ?? ''));
            if ($jalan !== '' || $kab !== '' || $prov !== '') {
                DB::table('alamat_pegawai')->insert([
                    'pegawai_id' => $pegawaiId,
                    'alamat' => $jalan ?: null,
                    'kota' => $kab ?: null,
                    'provinsi' => $prov ?: null,
                    'kabupaten' => $kab ?: null,
                    'kecamatan' => $kec ?: null,
                    'jenis_alamat' => 'Domisili',
                    'is_homebase' => 1,
                    'rt' => null,
                    'rw' => null,
                    'nomor_telepon' => null,
                    'kelurahan' => $kel ?: null,
                    'kode_pos' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
                $countAlamat++;
            }

            $keluarga = (string)($kv['Anggota Keluarga'] ?? '');
            $this->parseKeluarga($keluarga, $pegawaiId, $now, $countPas, $countAnak);

            foreach (($it['tabel'] ?? []) as $tbl) {
                $headers = $tbl['headers'] ?? [];
                $rows = $tbl['data'] ?? [];
                if (!$headers || !$rows) continue;
                $h = array_map(fn($x) => strtoupper(trim((string)$x)), $headers);

                if (in_array('TINGKAT', $h, true) && in_array('NAMA INSTANSI / LEMBAGA', $h, true)) {
                    foreach ($rows as $r) { $this->insertPendidikan($r, $pegawaiId, $now, $countPend); }
                } elseif (in_array('PANGKAT', $h, true) && $this->hasHeader($h, 'GOL')) {
                    foreach ($rows as $r) { $this->insertPangkat($r, $pegawaiId, $now, $countPangkat); }
                } elseif ($this->hasHeader($h, 'JABATAN') && ($this->hasHeader($h, 'MULAI') || $this->hasHeader($h, 'SAMPAI'))) {
                    foreach ($rows as $r) { $this->insertJabatan($r, $pegawaiId, $now, $countJab); }
                } elseif ($this->hasHeader($h, 'KURSUS') || $this->hasHeader($h, 'LATIHAN') || $this->hasHeader($h, 'DIKLAT')) {
                    foreach ($rows as $r) { $this->insertPelatihan($r, $pegawaiId, $now, $countPel); }
                } elseif ($this->hasHeader($h, 'PENGHARGAAN') || $this->hasHeader($h, 'LENCANA')) {
                    foreach ($rows as $r) { $this->insertPenghargaan($r, $pegawaiId, $now, $countPeng); }
                }
            }
        }

        DB::statement('PRAGMA foreign_keys=ON;');
        $this->command?->info("Seeder selesai. Pegawai:$countPeg Alamat:$countAlamat Pasangan:$countPas Anak:$countAnak Pendidikan:$countPend Pangkat:$countPangkat Jabatan:$countJab Pelatihan:$countPel Penghargaan:$countPeng");
    }

    private function clean(string $v): string
    {
        $v = trim(preg_replace('/\s+/', ' ', $v));
        if ($v === '-' || $v === '--' || strtolower($v) === 'null') return '';
        return $v;
    }

    private function nipFromFile(string $file): string
    {
        if (preg_match('/drh_(\d+)_/i', $file, $m)) return $m[1];
        return '';
    }

    private function parseTtl(string $ttl): array
    {
        $ttl = trim($ttl);
        if ($ttl === '') return [null, null];
        $parts = preg_split('/,\s*/', $ttl, 2);
        $tempat = $this->clean($parts[0] ?? '');
        $tglRaw = trim($parts[1] ?? '');
        $tgl = $this->parseDate($tglRaw);
        return [$tempat ?: null, $tgl];
    }

    private function parseDate(string $s): ?string
    {
        $s = trim($s);
        if ($s === '' || $s === '-' || $s === '--') return null;
        $bulan = [
            'januari' => '01', 'februari' => '02', 'maret' => '03', 'april' => '04', 'mei' => '05', 'juni' => '06',
            'juli' => '07', 'agustus' => '08', 'september' => '09', 'oktober' => '10', 'november' => '11', 'desember' => '12'
        ];
        if (preg_match('/(\d{1,2})\s+([A-Za-z]+)\s+(\d{4})/u', $s, $m)) {
            $b = $bulan[strtolower($m[2])] ?? null;
            if ($b) return sprintf('%04d-%02d-%02d', (int)$m[3], (int)$b, (int)$m[1]);
        }
        if (preg_match('/(\d{4})-(\d{2})-(\d{2})/', $s, $m)) return $m[1] . '-' . $m[2] . '-' . $m[3];
        if (preg_match('/(\d{2})[\/\-](\d{2})[\/\-](\d{4})/', $s, $m)) return $m[3] . '-' . $m[2] . '-' . $m[1];
        if (preg_match('/^(\d{4})$/', $s, $m)) return $m[1] . '-01-01';
        return null;
    }

    private function parseNama(string $full): array
    {
        $s = trim(preg_replace('/\s+/', ' ', $full));
        $gelarDepan = null;
        $depanList = ['PROF. DR.', 'PROF.', 'DRS.', 'DRA.', 'DR.', 'IR.', 'HJ.', 'H.'];
        foreach ($depanList as $g) {
            if (stripos($s, $g . ' ') === 0) {
                $gelarDepan = trim($g);
                $s = trim(substr($s, strlen($g)));
                break;
            }
        }
        $gelarBelakang = null;
        $nama = $s;
        if (strpos($s, ',') !== false) {
            $parts = explode(',', $s);
            $nama = trim(array_shift($parts));
            $gelarBelakang = trim(implode(', ', array_map(fn($x) => trim($x), $parts)));
            $gelarBelakang = trim($gelarBelakang, " ,");
            if ($gelarBelakang === '') $gelarBelakang = null;
        }
        return [$gelarDepan, $nama ?: $full, $gelarBelakang];
    }

    private function inferStatus(string $jabatan, string $nip): string
    {
        $j = strtolower($jabatan);
        if (str_contains($j, 'hakim ad hoc')) return 'Hakim Ad Hoc';
        if (str_contains($j, 'pppk')) return 'PPPK';
        if (str_contains($j, 'honorer')) return 'Honorer';
        return 'PNS';
    }

    private function hasHeader(array $h, string $needle): bool
    {
        foreach ($h as $x) {
            if (str_contains($x, strtoupper($needle))) return true;
        }
        return false;
    }

    private function val(array $row, array $keys): string
    {
        foreach ($keys as $k) {
            if (array_key_exists($k, $row)) return $this->clean((string)$row[$k]);
            foreach ($row as $rk => $rv) {
                if (strtoupper(trim((string)$rk)) === strtoupper($k)) return $this->clean((string)$rv);
            }
        }
        return '';
    }

    private function parseKeluarga(string $text, int $pegawaiId, $now, int &$countPas, int &$countAnak): void
    {
        $text = trim($text);
        if ($text === '') return;
        if (preg_match('/Pasangan\s*:\s*(.+?)(?:\nAnak\s*:|$)/si', $text, $m)) {
            $namaPas = $this->clean($m[1]);
            if ($namaPas !== '' && strtolower($namaPas) !== '-') {
                DB::table('pasangan_pegawai')->insert([
                    'pegawai_id' => $pegawaiId,
                    'nama' => $namaPas,
                    'status_perkawinan' => 'Kawin',
                    'masih_hidup' => 'Ya',
                    'berhak_tunjangan' => 'Ya',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
                $countPas++;
            }
        }
        if (preg_match('/Anak\s*:\s*(.+)$/si', $text, $m)) {
            $anakBlock = trim($m[1]);
            $lines = preg_split('/\n+/', $anakBlock);
            $ke = 0;
            foreach ($lines as $line) {
                $line = trim($line);
                $line = preg_replace('/^\d+\.?\s*/', '', $line);
                $line = $this->clean($line);
                if ($line === '' || strtolower($line) === '-') continue;
                $ke++;
                DB::table('anak_pegawai')->insert([
                    'pegawai_id' => $pegawaiId,
                    'hubungan_keluarga' => 'Anak Kandung',
                    'anak_ke' => (string)$ke,
                    'nama' => $line,
                    'berhak_tunjangan' => 'Ya',
                    'status_perkawinan' => 'Belum Kawin',
                    'masih_hidup' => 'Ya',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
                $countAnak++;
            }
        }
    }

    private function insertPendidikan(array $r, int $pegawaiId, $now, int &$count): void
    {
        $nama = $this->val($r, ['NAMA INSTANSI / LEMBAGA', 'NAMA SEKOLAH', 'NAMA_INSTANSI']);
        $tingkat = $this->val($r, ['TINGKAT']);
        $jurusan = $this->val($r, ['JURUSAN']);
        $tahun = $this->val($r, ['STTB/TANDA LULUS/IJAZAH TAHUN', 'TAHUN LULUS', 'TAHUN']);
        $tempat = $this->val($r, ['TEMPAT']);
        $kepala = $this->val($r, ['NAMA KEPALA SEKOLAH DIREKTUR/ DEKAN/PRO-MOTOR', 'NAMA KEPALA']);
        if ($nama === '' && $tingkat === '') return;
        $tahunNum = preg_replace('/[^0-9]/', '', $tahun);
        $isTinggi = in_array(strtoupper($tingkat), ['S-1','S-2','S-3','D-III','D-IV','D3','D4','S1','S2','S3','PROFESI'], true);
        DB::table('pendidikan_pegawai')->insert([
            'pegawai_id' => $pegawaiId,
            'flag_pendidikan' => $isTinggi ? 'Pendidikan Tinggi' : 'Pendidikan Umum',
            'tingkat_pendidikan' => $tingkat ?: null,
            'tahun_lulus' => $tahunNum ?: null,
            'negara' => $tempat ?: 'Indonesia',
            'nama_sekolah' => $nama ?: null,
            'nomor_ijazah' => null,
            'nama_kepala' => $kepala ?: ($jurusan ?: null),
            'tanggal_ijazah' => null,
            'nomor_surat_gelar_bkn' => null,
            'tanggal_pencantuman_gelar' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $count++;
    }

    private function insertPangkat(array $r, int $pegawaiId, $now, int &$count): void
    {
        $pangkat = $this->val($r, ['PANGKAT']);
        $gol = $this->val($r, ['GOL', 'GOL.', 'GOLONGAN']);
        $tmt = $this->parseDate($this->val($r, ['BERLAKU TERHITUNG MULAI TANGGAL', 'TMT']));
        $gaji = $this->val($r, ['GAJI POKOK']);
        $pejabat = $this->val($r, ['SURAT KPUTUSAN PEJABAT', 'SURAT KEPUTUSAN PEJABAT', 'PEJABAT']);
        $no = $this->val($r, ['NOMOR', 'PERATURAN YANG DI JADIKAN DASAR NOMOR']);
        $tglSk = $this->parseDate($this->val($r, ['TGL', 'TANGGAL']));
        if ($pangkat === '' && $gol === '') return;
        DB::table('pangkat_pegawai')->insert([
            'pegawai_id' => $pegawaiId,
            'nomor_sk' => $no ?: null,
            'jenis_pangkat' => null,
            'nomor_persetujuan' => null,
            'tanggal_persetujuan_teknis' => null,
            'tingkat_pendidikan' => null,
            'tmt_golongan' => $tmt,
            'golongan_ruang' => trim($pangkat . ($gol ? " ($gol)" : '')) ?: null,
            'masa_kerja_tahun' => null,
            'masa_kerja_bulan' => null,
            'tanggal_sk_pangkat' => $tglSk,
            'gaji_pokok' => $gaji ?: null,
            'jabatan_penanda' => $pejabat ?: null,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $count++;
    }

    private function insertJabatan(array $r, int $pegawaiId, $now, int &$count): void
    {
        $jab = $this->val($r, ['JABATAN/ PEKERJAAN', 'JABATAN', 'PEKERJAAN']);
        $mulaiSampai = $this->val($r, ['MULAI DAN SAMPAI', 'MULAI SAMPAI', 'TMT']);
        $gol = $this->val($r, ['GOL', 'GOL.']);
        $gaji = $this->val($r, ['GAJI POKOK']);
        $pejabat = $this->val($r, ['SURAT KEPUTUSAN PEJABAT', 'PEJABAT']);
        $no = $this->val($r, ['NOMOR']);
        $tgl = $this->parseDate($this->val($r, ['TGL', 'TANGGAL']));
        if ($jab === '') return;
        $tmt = null;
        if (preg_match('/(\d{1,2}\s+[A-Za-z]+\s+\d{4}|\d{4}-\d{2}-\d{2}|\d{2}[\/\-]\d{2}[\/\-]\d{4})/', $mulaiSampai, $m)) {
            $tmt = $this->parseDate($m[1]);
        }
        DB::table('jabatan_pegawai')->insert([
            'pegawai_id' => $pegawaiId,
            'jenis_jabatan' => 'Struktural/Fungsional',
            'kelompok_jabatan' => null,
            'lokasi' => 'Pengadilan Negeri Yogyakarta',
            'unit_kerja' => null,
            'jabatan' => $jab,
            'pejabat_sk' => $pejabat ?: null,
            'tgl_pelantikan' => null,
            'nomor_sk' => $no ?: null,
            'tanggal_sk' => $tgl,
            'pejabat_penanda' => $pejabat ?: null,
            'tmt_sk' => $tmt,
            'tmt_spmt' => null,
            'nomor_spmt' => null,
            'tanggal_spmt' => null,
            'pejabat_spmt' => null,
            'jenis_mutasi' => null,
            'tmt_jabatan' => $tmt,
            'kppn' => null,
            'lokasi_taspen' => null,
            'pangkat_golongan' => $gol ?: null,
            'gaji_pokok' => $gaji ?: null,
            'masa_kerja' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $count++;
    }

    private function insertPelatihan(array $r, int $pegawaiId, $now, int &$count): void
    {
        $nama = $this->val($r, ['NAMA KURSUS/LATIHAN', 'NAMA PELATIHAN', 'NAMA DIKLAT']);
        $lamaMulai = $this->val($r, ['LAMANYA TGL MULAI', 'TGL MULAI', 'MULAI']);
        $nomorTglSelesai = $this->val($r, ['NOMOR TGL SELESAI', 'TGL SELESAI', 'SELESAI']);
        $tempat = $this->val($r, ['TEMPAT']);
        $instansi = $this->val($r, ['INSTITUSI PENYELENGGARA', 'PENYELENGGARA']);
        if ($nama === '') return;
        $tahun = null;
        if (preg_match('/(19\d{2}|20\d{2})/', $lamaMulai . ' ' . $nomorTglSelesai, $m)) $tahun = $m[1];
        DB::table('pelatihan_pegawai')->insert([
            'pegawai_id' => $pegawaiId,
            'jalur_pelatihan' => 'Diklat/Kursus',
            'nama_pelatihan' => $nama,
            'instansi_penyelenggara' => $instansi ?: null,
            'nomor_sertifikat' => null,
            'tanggal_sertifikat' => null,
            'jumlah_jam' => null,
            'tahun_pelatihan' => $tahun,
            'tempat_pelaksanaan' => $tempat ?: null,
            'biaya' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $count++;
    }

    private function insertPenghargaan(array $r, int $pegawaiId, $now, int &$count): void
    {
        $nama = $this->val($r, ['NAMA/BINTANG LENCANA PENGHARGAAN', 'NAMA PENGHARGAAN']);
        $tahun = $this->val($r, ['TAHUN PEROLEHAN', 'TAHUN']);
        $inst = $this->val($r, ['NAMA NEGARA/INSTANSI YANG MEMBERI', 'INSTANSI']);
        if ($nama === '') return;
        $tahunNum = preg_replace('/[^0-9]/', '', $tahun);
        DB::table('penghargaan_pegawai')->insert([
            'pegawai_id' => $pegawaiId,
            'nama_tanda_jasa' => $nama,
            'nama_penghargaan' => $nama,
            'tahun' => $tahunNum ?: null,
            'negara' => 'Indonesia',
            'nomor_sk' => null,
            'tanggal_sk' => null,
            'nomor_urut' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $count++;
    }
}
