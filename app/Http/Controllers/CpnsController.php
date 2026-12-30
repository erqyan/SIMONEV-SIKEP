<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Support\ActivityLog;

class CpnsController extends Controller
{
    private array $fields = [
        'jenis_nip','nip','tahun','tmt','status','kelompok_jabatan','lokasi','unit_kerja','jabatan','pejabat_sk',
        'nomor_sk_cpns','nomor_persetujuan_teknis','tingkat_pendidikan','jenis_pangkat','golongan_cpns','gaji_pokok',
        'jabatan_ttd_sk','tanggal_sk_cpns','masa_kerja','tanggal_persetujuan_teknis','tmt_spmt','nomor_spmt','tanggal_spmt',
        'pejabat_spmt','tmt_sk','kppn','lokasi_taspen','masa_kerja_fiktif','masa_kerja_honor','masa_kerja_swasta'
    ];

    public function indexData(Request $request)
    {
        $q = DB::table('cpns_pegawai');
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
        foreach (['sk_cpns_file','dok_persetujuan_teknis_file'] as $f) {
            if ($request->hasFile($f)) $data[$f] = $request->file($f)->store('cpns', 'public');
        }
        if ($request->cpns_id) {
            $old = (array) DB::table('cpns_pegawai')->where('id', $request->cpns_id)->first();
            $data['updated_at'] = now();
            DB::table('cpns_pegawai')->where('id', $request->cpns_id)->update($data);
            ActivityLog::record($request->pegawai_id ?? ($old['pegawai_id'] ?? null), 'CPNS', 'Ubah', $old, $data);
            return response()->json(['status' => 'success']);
        }
        $data['created_at'] = now();
        DB::table('cpns_pegawai')->insert($data);
        ActivityLog::record($request->pegawai_id ?? null, 'CPNS', 'Tambah', null, $data);
        return response()->json(['status' => 'success']);
    }

    public function destroy($id)
    {
        $row = DB::table('cpns_pegawai')->where('id', $id)->first();
        if ($row) {
            foreach (['sk_cpns_file','dok_persetujuan_teknis_file'] as $f) {
                if ($row->$f) Storage::disk('public')->delete($row->$f);
            }
        }
                ActivityLog::record($row->pegawai_id ?? null, 'CPNS', 'Hapus', (array)$row, null);
        DB::table('cpns_pegawai')->where('id', $id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Data CPNS berhasil dihapus']);
    }
}
