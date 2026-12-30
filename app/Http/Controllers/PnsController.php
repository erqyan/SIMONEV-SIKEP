<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Support\ActivityLog;

class PnsController extends Controller
{
    private array $fields = [
        'jenis_nip','nip','tahun','tmt','status','kelompok_jabatan','lokasi','unit_kerja','jabatan','pejabat_sk',
        'nomor_sk_pns','nomor_persetujuan_teknis','tingkat_pendidikan','jenis_pangkat','golongan_pns','gaji_pokok',
        'jabatan_ttd_sk','tanggal_sk_pns','masa_kerja','tanggal_persetujuan_teknis','tmt_spmt','nomor_spmt','tanggal_spmt',
        'pejabat_spmt','tmt_sk','kppn','lokasi_taspen'
    ];

    public function indexData(Request $request)
    {
        $q = DB::table('pns_pegawai');
        $ids = $request->input('pegawai_ids', $request->input('pegawai_id'));
        if (is_string($ids)) $ids = array_filter(explode(',', $ids));
        if (is_array($ids)) $ids = array_values(array_filter($ids, fn($v)=>$v!==null && $v!==''));
        if (empty($ids)) return response()->json([]);
        $q->whereIn('pegawai_id', $ids);
        return response()->json($q->orderBy('id')->get());
    }

    public function store(Request $request)
    {
        $data = ['pegawai_id' => $request->pegawai_id];
        foreach ($this->fields as $f) { $data[$f] = $request->input($f); }
        foreach (['sk_pns_file','dok_persetujuan_teknis_file'] as $f) {
            if ($request->hasFile($f)) $data[$f] = $request->file($f)->store('pns', 'public');
        }
        if ($request->pns_id) {
            $old = (array) DB::table('pns_pegawai')->where('id', $request->pns_id)->first();
            $data['updated_at'] = now();
            DB::table('pns_pegawai')->where('id', $request->pns_id)->update($data);
            ActivityLog::record($request->pegawai_id ?? ($old['pegawai_id'] ?? null), 'PNS', 'Ubah', $old, $data);
            return response()->json(['status' => 'success']);
        }
        $data['created_at'] = now();
        DB::table('pns_pegawai')->insert($data);
        ActivityLog::record($request->pegawai_id ?? null, 'PNS', 'Tambah', null, $data);
        return response()->json(['status' => 'success']);
    }

    public function destroy($id)
    {
        $row = DB::table('pns_pegawai')->where('id', $id)->first();
        if ($row) {
            foreach (['sk_pns_file','dok_persetujuan_teknis_file'] as $f) {
                if ($row->$f) Storage::disk('public')->delete($row->$f);
            }
        }
                ActivityLog::record($row->pegawai_id ?? null, 'PNS', 'Hapus', (array)$row, null);
        DB::table('pns_pegawai')->where('id', $id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Data PNS berhasil dihapus']);
    }
}
