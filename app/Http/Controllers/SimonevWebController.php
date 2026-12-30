<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Services\AccessControl;

class SimonevWebController extends Controller
{
    public function index(): View
    {
        return view('auth.login');
    }

    public function login(): View
    {
        return view('auth.login');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $input = strtolower((string)$request->input('username'));
        
        $roleKey = match(true) {
            str_contains($input, 'petugas') => AccessControl::ROLE_PETUGAS,
            str_contains($input, 'reviewer') || str_contains($input, 'pimpinan') => AccessControl::ROLE_REVIEWER,
            default => AccessControl::ROLE_ADMIN
        };

        session([
            'active_role_key' => $roleKey,
            'active_role' => AccessControl::currentRoleLabel()
        ]);

        return redirect()->route('dashboard')->with('success', 'Selamat datang! Anda masuk sebagai ' . AccessControl::currentRoleLabel());
    }

    public function switchRole(string $role): RedirectResponse
    {
        $roleKey = match($role) {
            'petugas' => AccessControl::ROLE_PETUGAS,
            'reviewer', 'pimpinan' => AccessControl::ROLE_REVIEWER,
            default => AccessControl::ROLE_ADMIN
        };

        session([
            'active_role_key' => $roleKey,
            'active_role' => AccessControl::currentRoleLabel()
        ]);

        return redirect()->route('dashboard')->with('info', 'Peran antarmuka dialihkan ke: ' . AccessControl::currentRoleLabel() . '. Menu dan hak akses telah disesuaikan.');
    }

    public function dashboard(): View
    {
        return view('pegawai.show', ['id' => 1]);
    }

    public function pegawai(): View
    {
        return view('pegawai.index');
    }

    public function showPegawai(int $id): View
    {
        return view('pegawai.show', ['id' => $id]);
    }

    public function monitoring(): View
    {
        return view('monitoring.index');
    }

    public function showMonitoring(int $id): View
    {
        return view('monitoring.show', ['id' => $id]);
    }

    public function temuan(): View
    {
        return view('temuan.index');
    }

    public function showTemuan(int $id): View
    {
        return view('temuan.show', ['id' => $id]);
    }

    private function pembaruanQuery(Request $request)
    {
        $q = \DB::table('riwayat_pembaruan')->orderByDesc('id');
        if ($request->filled('modul')) $q->where('modul', $request->modul);
        if ($request->filled('aksi')) $q->where('aksi', $request->aksi);
        if ($request->filled('pegawai_id')) $q->where('pegawai_id', $request->pegawai_id);
        if ($request->filled('q')) {
            $s = $request->q;
            $q->where(function($w) use ($s){
                $w->where('pegawai_nama','like',"%$s%")
                  ->orWhere('modul','like',"%$s%")
                  ->orWhere('nilai_baru','like',"%$s%")
                  ->orWhere('nilai_lama','like',"%$s%")
                  ->orWhere('petugas','like',"%$s%");
            });
        }
        return $q;
    }

    private function diffRingkas($oldVal, $newVal, $aksi): array
    {
        $decode = function($v){
            if(!$v) return [];
            $d = json_decode($v, true);
            return is_array($d) ? $d : ['nilai'=>(string)$v];
        };
        $oldArr = $decode($oldVal); $newArr = $decode($newVal);
        $ignore = ['id','pegawai_id','created_at','updated_at','deleted_at'];
        $norm = function($v){
            if(is_array($v)) return json_encode($v, JSON_UNESCAPED_UNICODE);
            if(is_bool($v)) return $v ? '1':'0';
            if($v===null) return '';
            $s = trim((string)$v);
            if(preg_match('/^\d{4}-\d{2}-\d{2}/',$s)){ $ts=strtotime($s); if($ts!==false) $s=date('Y-m-d H:i:s',$ts); }
            return $s;
        };
        $keys = array_keys($newArr); if(empty($keys)) $keys = array_keys($oldArr);
        $lama=[]; $baru=[];
        foreach($keys as $k){
            if(in_array($k,$ignore,true)) continue;
            $ov=$norm($oldArr[$k]??null); $nv=$norm($newArr[$k]??null);
            $label = ucwords(str_replace('_',' ',$k));
            if($aksi==='Tambah'){ if($nv!=='') $baru[]=$label.': '.$nv; }
            elseif($aksi==='Hapus'){ if($ov!=='') $lama[]=$label.': '.$ov; }
            else { if($ov!==$nv){ $lama[]=$label.': '.($ov!==''?$ov:'(kosong)'); $baru[]=$label.': '.($nv!==''?$nv:'(kosong)'); } }
        }
        return [implode('; ', $lama) ?: '-', implode('; ', $baru) ?: '-'];
    }

    public function pembaruan(Request $request): View
    {
        $q = $this->pembaruanQuery($request);
        $rows = (clone $q)->limit(500)->get();
        $base = \DB::table('riwayat_pembaruan');
        $total = (clone $base)->count();
        $totalTambah = (clone $base)->where('aksi','Tambah')->count();
        $totalUbah = (clone $base)->where('aksi','Ubah')->count();
        $totalHapus = (clone $base)->where('aksi','Hapus')->count();
        $totalPegawai = (clone $base)->whereNotNull('pegawai_id')->distinct()->count('pegawai_id');
        $modulList = \DB::table('riwayat_pembaruan')->whereNotNull('modul')->distinct()->orderBy('modul')->pluck('modul');
        $perModul = collect(); $perBulan = collect();
        return view('pembaruan.index', compact('rows','total','totalTambah','totalUbah','totalHapus','totalPegawai','modulList','perModul','perBulan'));
    }

    public function exportPembaruan(Request $request)
    {
        $rows = $this->pembaruanQuery($request)->get();
        $filename = 'riwayat-pembaruan-'.now()->format('Ymd-His').'.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];
        return response()->stream(function() use ($rows){
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['No','Waktu','Pegawai','ID Pegawai','Modul','Aksi','Nilai Lama (atribut diubah)','Nilai Baru (atribut diubah)','Petugas']);
            foreach($rows as $i => $r){
                [$lama,$baru] = $this->diffRingkas($r->nilai_lama, $r->nilai_baru, $r->aksi ?? '');
                fputcsv($out, [
                    $i+1,
                    $r->created_at ? \Carbon\Carbon::parse($r->created_at)->format('d/m/Y H:i:s') : '',
                    $r->pegawai_nama,
                    $r->pegawai_id,
                    $r->modul,
                    $r->aksi,
                    $lama,
                    $baru,
                    $r->petugas,
                ]);
            }
            fclose($out);
        }, 200, $headers);
    }

    public function cetakPembaruan(Request $request): View
    {
        $rows = $this->pembaruanQuery($request)->get();
        $rows = $rows->map(function($r){
            [$lama,$baru] = $this->diffRingkas($r->nilai_lama, $r->nilai_baru, $r->aksi ?? '');
            $r->ringkas_lama = $lama;
            $r->ringkas_baru = $baru;
            return $r;
        });
        return view('pembaruan.cetak', compact('rows'));
    }

    public function verifikasi(): View|RedirectResponse
    {
        if (!AccessControl::hasMenuAccess('verifikasi')) {
            return redirect()->route('dashboard')->with('error', 'Akses Ditolak: Menu Verifikasi & Approval hanya diperuntukkan bagi Reviewer / Pimpinan Satker.');
        }

        return view('verifikasi.index');
    }

    public function rekapitulasi(): View
    {
        return view('rekapitulasi.index');
    }

    public function laporan(): View|RedirectResponse
    {
        if (!AccessControl::hasMenuAccess('laporan')) {
            return redirect()->route('dashboard')->with('error', 'Akses Ditolak: Pengesahan & Pengunduhan Laporan Monev Resmi memerlukan hak akses Reviewer/Pimpinan atau Administrator.');
        }

        return view('laporan.index');
    }

    public function kamus(): View|RedirectResponse
    {
        if (!AccessControl::hasMenuAccess('kamus')) {
            return redirect()->route('dashboard')->with('error', 'Akses Ditolak: Pengelolaan Kamus Parameter Monitoring hanya dapat diakses oleh Administrator Satker.');
        }

        return view('kamus.index');
    }

    public function pengguna(): View|RedirectResponse
    {
        if (!AccessControl::hasMenuAccess('pengguna')) {
            return redirect()->route('dashboard')->with('error', 'Akses Ditolak: Manajemen Pengguna & Role hanya dapat diakses oleh Administrator Satker.');
        }

        return view('pengguna.index');
    }

    public function pengaturan(): View|RedirectResponse
    {
        if (!AccessControl::hasMenuAccess('pengaturan')) {
            return redirect()->route('dashboard')->with('error', 'Akses Ditolak: Pengaturan Satker & Penguncian Periode hanya dapat diakses oleh Administrator Satker.');
        }

        return view('pengaturan.index');
    }
}
