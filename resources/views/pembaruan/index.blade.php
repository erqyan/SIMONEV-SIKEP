@extends('layouts.app')

@section('title', 'Riwayat Pembaruan Data SIKEP (Audit Trail)')

@section('content')
<div class="container-fluid px-0">

    <div class="profile-banner" style="background: linear-gradient(135deg, var(--ma-dark) 0%, var(--ma-navy) 60%, var(--ma-teal-deep) 100%);">
        <div style="display:flex; align-items:center; gap:14px; flex-wrap:wrap;">
            <div class="bp-photo" style="width:62px; height:62px; border-radius:50%; background:#fff; display:flex; align-items:center; justify-content:center; font-size:1.8rem; color:#1B2F4B; border:2px solid rgba(255,255,255,0.35); flex-shrink: 0;">
                <i class="bi bi-graph-up-arrow"></i>
            </div>
            <div style="min-width: 0;">
                <h1 class="bp-name mb-1" style="font-family:'Outfit',sans-serif; font-size:1.15rem; font-weight:700;">Riwayat Pembaruan Data SIKEP</h1>
                <div style="font-size:0.82rem; color:#FCD34D; font-weight:500;">Audit Trail nyata dari aktivitas tambah / ubah / hapus data modul</div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-3 col-6"><div class="daftar-panel" style="padding:14px;"><div class="small text-muted">Total Aktivitas</div><div style="font-size:1.6rem;font-weight:700;color:#1B2F4B;">{{ $total }}</div></div></div>
        <div class="col-md-2 col-6"><div class="daftar-panel" style="padding:14px;"><div class="small text-muted">Tambah</div><div style="font-size:1.6rem;font-weight:700;color:#10B981;">{{ $totalTambah }}</div></div></div>
        <div class="col-md-2 col-6"><div class="daftar-panel" style="padding:14px;"><div class="small text-muted">Ubah</div><div style="font-size:1.6rem;font-weight:700;color:#D97706;">{{ $totalUbah }}</div></div></div>
        <div class="col-md-2 col-6"><div class="daftar-panel" style="padding:14px;"><div class="small text-muted">Hapus</div><div style="font-size:1.6rem;font-weight:700;color:#EF4444;">{{ $totalHapus }}</div></div></div>
        <div class="col-md-3 col-6"><div class="daftar-panel" style="padding:14px;"><div class="small text-muted">Pegawai Terdampak</div><div style="font-size:1.6rem;font-weight:700;color:#2563EB;">{{ $totalPegawai }}</div></div></div>
    </div>


    <div class="daftar-panel" style="padding:16px;">
        <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;align-items:end;margin-bottom:12px;">
            <div>
                <h6 style="font-weight:700;color:#1B2F4B;margin:0;">Log Aktivitas Data</h6>
                <div class="small text-muted">Sumber: tabel <code>riwayat_pembaruan</code> (otomatis saat simpan/ubah/hapus modul).</div>
                <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:8px;">
                    <a class="btn btn-sm btn-outline-success" href="{{ route('pembaruan.export', request()->query()) }}"><i class="bi bi-file-earmark-spreadsheet"></i> Export CSV</a>
                    <a class="btn btn-sm btn-outline-danger" href="{{ route('pembaruan.cetak', request()->query()) }}" target="_blank"><i class="bi bi-printer"></i> Cetak / PDF</a>
                </div>
            </div>
            <form method="GET" action="{{ route('pembaruan.index') }}" style="display:flex;gap:8px;flex-wrap:wrap;align-items:end;">
                <div>
                    <label class="small text-muted">Modul</label>
                    <select name="modul" class="form-control form-control-sm">
                        <option value="">Semua</option>
                        @foreach($modulList as $m)
                            <option value="{{ $m }}" {{ request('modul')==$m?'selected':'' }}>{{ $m }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="small text-muted">Aksi</label>
                    <select name="aksi" class="form-control form-control-sm">
                        <option value="">Semua</option>
                        @foreach(['Tambah','Ubah','Hapus'] as $a)
                            <option value="{{ $a }}" {{ request('aksi')==$a?'selected':'' }}>{{ $a }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="small text-muted">Cari</label>
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="pegawai/modul/nilai...">
                </div>
                <button class="btn btn-sm btn-primary" type="submit"><i class="bi bi-funnel"></i> Filter</button>
                <a class="btn btn-sm btn-outline-secondary" href="{{ route('pembaruan.index') }}">Reset</a>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table-daftar" style="width:100%;min-width:1100px;">
                <thead>
                    <tr>
                        <th style="width:50px;">NO</th>
                        <th style="width:160px;">WAKTU</th>
                        <th>PEGAWAI</th>
                        <th style="width:180px;">MODUL</th>
                        <th style="width:90px;">AKSI</th>
                        <th>NILAI LAMA</th>
                        <th>NILAI BARU</th>
                        <th style="width:140px;">PETUGAS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rows as $i => $r)
                        @php
                            $aksiColor = $r->aksi==='Tambah' ? '#10B981' : ($r->aksi==='Hapus' ? '#EF4444' : '#D97706');
                            $decode = function($v){
                                if(!$v) return [];
                                $d = json_decode($v, true);
                                return is_array($d) ? $d : ['nilai' => (string)$v];
                            };
                            $oldArr = $decode($r->nilai_lama);
                            $newArr = $decode($r->nilai_baru);
                            $ignore = ['id','pegawai_id','created_at','updated_at','deleted_at'];
                            $norm = function($v){
                                if(is_array($v)) return json_encode($v, JSON_UNESCAPED_UNICODE);
                                if(is_bool($v)) return $v ? '1':'0';
                                if($v===null) return '';
                                $s = trim((string)$v);
                                if(preg_match('/^\d{4}-\d{2}-\d{2}/',$s)){ $ts=strtotime($s); if($ts!==false) $s=date('Y-m-d H:i:s',$ts); }
                                return $s;
                            };
                            $changes = [];
                            $keys = array_keys($newArr); // hanya atribut yang dikirim/diubah
                            if(empty($keys)) $keys = array_keys($oldArr);
                            foreach($keys as $k){
                                if(in_array($k,$ignore,true)) continue;
                                $ov = $norm($oldArr[$k] ?? null);
                                $nv = $norm($newArr[$k] ?? null);
                                if($ov === $nv) continue;
                                $label = ucwords(str_replace('_',' ',$k));
                                $changes[] = ['label'=>$label,'old'=>$ov,'new'=>$nv];
                            }
                            $ringkasLama = '-';
                            $ringkasBaru = '-';
                            if($r->aksi === 'Tambah'){
                                $ringkasLama = '-';
                                $pairs = [];
                                foreach($newArr as $k=>$v){ if(in_array($k,$ignore,true)) continue; $vv=$norm($v); if($vv==='') continue; $pairs[] = ucwords(str_replace('_',' ',$k)).': '.$vv; if(count($pairs)>=6) break; }
                                $ringkasBaru = $pairs ? implode(', ', $pairs) : (\Illuminate\Support\Str::limit((string)$r->nilai_baru, 180) ?: '-');
                            } elseif($r->aksi === 'Hapus'){
                                $pairs = [];
                                foreach($oldArr as $k=>$v){ if(in_array($k,$ignore,true)) continue; $vv=$norm($v); if($vv==='') continue; $pairs[] = ucwords(str_replace('_',' ',$k)).': '.$vv; if(count($pairs)>=6) break; }
                                $ringkasLama = $pairs ? implode(', ', $pairs) : (\Illuminate\Support\Str::limit((string)$r->nilai_lama, 180) ?: '-');
                                $ringkasBaru = '-';
                            } else {
                                if($changes){
                                    $ringkasLama = collect($changes)->take(6)->map(fn($c)=>$c['label'].': '.($c['old']!==''?$c['old']:'(kosong)'))->implode("\n");
                                    $ringkasBaru = collect($changes)->take(6)->map(fn($c)=>$c['label'].': '.($c['new']!==''?$c['new']:'(kosong)'))->implode("\n");
                                    if(count($changes) > 6){ $ringkasLama .= "\n..."; $ringkasBaru .= "\n..."; }
                                } else {
                                    $ringkasLama = '(tidak ada perubahan data)';
                                    $ringkasBaru = '(tidak ada perubahan data)';
                                }
                            }
                        @endphp
                        <tr class="{{ $i%2===0 ? 'da-row-gray' : '' }}">
                            <td>{{ $i+1 }}</td>
                            <td class="small">{{ $r->created_at ? \Carbon\Carbon::parse($r->created_at)->format('d M Y H:i:s') : '-' }}</td>
                            <td>
                                <div class="fw-bold">{{ $r->pegawai_nama ?: '-' }}</div>
                                <div class="small text-muted">ID: {{ $r->pegawai_id ?: '-' }}</div>
                            </td>
                            <td><span class="badge badge-kelompok">{{ $r->modul ?: '-' }}</span></td>
                            <td><span style="font-weight:700;color:{{ $aksiColor }};">{{ $r->aksi ?: '-' }}</span></td>
                            <td class="small" style="max-width:280px;white-space:pre-line;word-break:break-word;color:#6b7280;">{{ $ringkasLama }}</td>
                            <td class="small" style="max-width:280px;white-space:pre-line;word-break:break-word;">{{ $ringkasBaru }}</td>
                            <td class="small">{{ $r->petugas ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" style="text-align:center;color:#888;padding:18px;">Belum ada riwayat aktivitas. Tambah/ubah/hapus data modul dulu, lalu refresh halaman ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="small text-muted mt-2">Menampilkan maksimal 500 aktivitas terbaru.</div>
    </div>
</div>
@endsection


