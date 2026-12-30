<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

class ActivityLog
{
    public static function record($pegawaiId, ?string $modul, string $aksi, $nilaiLama = null, $nilaiBaru = null, ?string $dokumen = null): void
    {
        try {
            if ($aksi === 'Ubah' && !self::hasMeaningfulChange($nilaiLama, $nilaiBaru)) {
                return;
            }
            $pegawaiNama = null;
            if ($pegawaiId) {
                $pegawaiNama = DB::table('pegawai')->where('id', $pegawaiId)->value('nama');
            }
            DB::table('riwayat_pembaruan')->insert([
                'pegawai_id' => $pegawaiId ?: null,
                'pegawai_nama' => $pegawaiNama,
                'modul' => $modul,
                'aksi' => $aksi,
                'nilai_lama' => self::stringify($nilaiLama),
                'nilai_baru' => self::stringify($nilaiBaru),
                'dokumen' => $dokumen,
                'petugas' => session('active_role', 'Administrator Satker'),
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) {
            // jangan gagalkan CRUD utama bila logging gagal
        }
    }

    private static function hasMeaningfulChange($nilaiLama, $nilaiBaru): bool
    {
        $old = self::normalize($nilaiLama);
        $new = self::normalize($nilaiBaru);
        foreach ($new as $k => $v) {
            $ov = $old[$k] ?? null;
            if (!self::equalValue($ov, $v)) return true;
        }
        return false;
    }

    private static function normalize($v): array
    {
        if (is_string($v)) {
            $d = json_decode($v, true);
            if (is_array($d)) $v = $d;
        }
        if (!is_array($v)) return [];
        $ignore = ['id','created_at','updated_at','deleted_at'];
        $out = [];
        foreach ($v as $k => $val) {
            if (in_array($k, $ignore, true)) continue;
            if (is_bool($val)) { $out[$k] = $val ? '1' : '0'; continue; }
            if (is_int($val) || is_float($val)) { $out[$k] = (string)$val; continue; }
            if (is_array($val)) { $out[$k] = json_encode($val, JSON_UNESCAPED_UNICODE); continue; }
            if ($val === null) { $out[$k] = ''; continue; }
            $s = trim((string)$val);
            // normalisasi datetime "2026-01-01 00:00:00" vs "2026-01-01T00:00:00.000000Z" / "2026-01-01"
            if (preg_match('/^\d{4}-\d{2}-\d{2}/', $s)) {
                $ts = strtotime($s);
                if ($ts !== false) { $out[$k] = date('Y-m-d H:i:s', $ts); continue; }
            }
            $out[$k] = $s;
        }
        return $out;
    }

    private static function equalValue($a, $b): bool
    {
        $a = $a === null ? '' : trim((string)$a);
        $b = $b === null ? '' : trim((string)$b);
        if ($a === $b) return true;
        // numeric-like compare (1 vs "1", 0 vs false-as-string)
        if (is_numeric($a) && is_numeric($b) && (float)$a == (float)$b) return true;
        return false;
    }

    public static function summarize(array $data, array $keys = []): string
    {
        $pick = $keys ?: array_keys($data);
        $out = [];
        foreach ($pick as $k) {
            if (!array_key_exists($k, $data)) continue;
            $v = $data[$k];
            if ($v === null || $v === '') continue;
            if (is_array($v)) $v = json_encode($v, JSON_UNESCAPED_UNICODE);
            $out[] = $k . ': ' . $v;
        }
        $s = implode(', ', $out);
        return mb_strlen($s) > 500 ? mb_substr($s, 0, 500) . '…' : $s;
    }

    private static function stringify($v): ?string
    {
        if ($v === null || $v === '') return null;
        if (is_string($v)) return mb_strlen($v) > 1000 ? mb_substr($v, 0, 1000) . '…' : $v;
        $s = json_encode($v, JSON_UNESCAPED_UNICODE);
        return $s ? (mb_strlen($s) > 1000 ? mb_substr($s, 0, 1000) . '…' : $s) : null;
    }
}
