<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Support\ActivityLog;

class JabatanController extends Controller
{
    private array $jabatanFields = [
        'jenis_jabatan','kelompok_jabatan','lokasi','unit_kerja','jabatan','pejabat_sk','tgl_pelantikan',
        'nomor_sk','tanggal_sk','pejabat_penanda','tmt_sk','tmt_spmt','nomor_spmt','tanggal_spmt','pejabat_spmt',
        'jenis_mutasi','tmt_jabatan','kppn','lokasi_taspen','pangkat_golongan','gaji_pokok','masa_kerja'
    ];
    private array $plhFields = [
        'jenis_jabatan_plh','jabatan_dipangku','pejabat_diganti','nip_pejabat_diganti','tmt_mulai','tmt_selesai',
        'lama_menjabat','nomor_sk_plh','tanggal_sk_plh','pejabat_penanda_plh','tmt_sk_plh'
    ];
    private array $nonmaFields = [
        'jenis_instansi','nama_instansi','unit_kerja_nonma','alamat_instansi','jabatan_nonma','tingkat_jabatan_nonma',
        'status_kepegawaian_nonma','tmt_mulai_nonma','tmt_selesai_nonma','lama_menjabat_nonma','nomor_sk_nonma',
        'tanggal_sk_nonma','pejabat_penanda_nonma','tmt_sk_nonma'
    ];

    public function indexData(Request $request)
    {
        $ids = $request->input('pegawai_ids', $request->input('pegawai_id'));
        if (is_string($ids)) $ids = array_filter(explode(',', $ids));
        if (is_array($ids)) $ids = array_values(array_filter($ids, fn($v)=>$v!==null && $v!==''));
        if (empty($ids)) return response()->json([]);
        $jabatan = DB::table('jabatan_pegawai')->whereIn('pegawai_id', $ids)->orderBy('id')->get()->map(fn($r)=>array_merge((array)$r,['tipe'=>'jabatan']));
        $plh = DB::table('jabatan_plh_pegawai')->whereIn('pegawai_id', $ids)->orderBy('id')->get()->map(fn($r)=>array_merge((array)$r,['tipe'=>'plh']));
        $nonma = DB::table('jabatan_nonma_pegawai')->whereIn('pegawai_id', $ids)->orderBy('id')->get()->map(fn($r)=>array_merge((array)$r,['tipe'=>'nonma']));
        return response()->json($jabatan->concat($plh)->concat($nonma)->values());
    }

    public function store(Request $request)
    {
        $tipe = $request->input('tipe', 'jabatan');
        $map = [
            'jabatan' => ['table'=>'jabatan_pegawai','fields'=>$this->jabatanFields,'idKey'=>'jabatan_id','files'=>[],'label'=>'Jabatan'],
            'plh' => ['table'=>'jabatan_plh_pegawai','fields'=>$this->plhFields,'idKey'=>'jabatan_id','files'=>['sk_lainnya_file'],'label'=>'Jabatan PLH/PLT'],
            'nonma' => ['table'=>'jabatan_nonma_pegawai','fields'=>$this->nonmaFields,'idKey'=>'jabatan_id','files'=>['sk_pelepasan_file','sk_lainnya_file'],'label'=>'Jabatan Non MA'],
        ];
        $cfg = $map[$tipe] ?? $map['jabatan'];
        $data = ['pegawai_id' => $request->pegawai_id];
        foreach ($cfg['fields'] as $f) { $data[$f] = $request->input($f); }
        foreach ($cfg['files'] as $f) {
            if ($request->hasFile($f)) $data[$f] = $request->file($f)->store('jabatan', 'public');
        }
        $id = $request->input($cfg['idKey']);
        if ($id) {
            $old = (array) DB::table($cfg['table'])->where('id', $id)->first();
            $data['updated_at'] = now();
            DB::table($cfg['table'])->where('id', $id)->update($data);
            ActivityLog::record($request->pegawai_id ?? ($old['pegawai_id'] ?? null), $cfg['label'], 'Ubah', $old, $data);
            return response()->json(['status' => 'success']);
        }
        $data['created_at'] = now();
        DB::table($cfg['table'])->insert($data);
        ActivityLog::record($request->pegawai_id ?? null, $cfg['label'], 'Tambah', null, $data);
        return response()->json(['status' => 'success']);
    }

    public function destroy(Request $request, $id)
    {
        $tipe = $request->query('tipe', 'jabatan');
        $map = [
            'jabatan' => ['table'=>'jabatan_pegawai','files'=>[],'label'=>'Jabatan'],
            'plh' => ['table'=>'jabatan_plh_pegawai','files'=>['sk_lainnya_file'],'label'=>'Jabatan PLH/PLT'],
            'nonma' => ['table'=>'jabatan_nonma_pegawai','files'=>['sk_pelepasan_file','sk_lainnya_file'],'label'=>'Jabatan Non MA'],
        ];
        $cfg = $map[$tipe] ?? $map['jabatan'];
        $row = DB::table($cfg['table'])->where('id', $id)->first();
        if ($row) {
            foreach ($cfg['files'] as $f) { if (!empty($row->$f)) Storage::disk('public')->delete($row->$f); }
        }
        ActivityLog::record($row->pegawai_id ?? null, $cfg['label'], 'Hapus', (array)$row, null);
        DB::table($cfg['table'])->where('id', $id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Data jabatan berhasil dihapus']);
    }
}
