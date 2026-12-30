<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Support\ActivityLog;

class PpnController extends Controller
{
    private array $fields = [
        'jenis_keputusan','nomor_sk','tanggal_sk','tmt','jabatan_penanda','peraturan_gaji',
        'gaji_pokok','pangkat_golongan','masa_kerja_tahun','masa_kerja_bulan'
    ];

    public function indexData(Request $request)
    {
        $q = DB::table('ppn_pegawai');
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
        foreach (['sk_file','sk_lainnya_file'] as $f) {
            if ($request->hasFile($f)) $data[$f] = $request->file($f)->store('ppn', 'public');
        }
        if ($request->ppn_id) {
            $old = (array) DB::table('ppn_pegawai')->where('id', $request->ppn_id)->first();
            $data['updated_at'] = now();
            DB::table('ppn_pegawai')->where('id', $request->ppn_id)->update($data);
            ActivityLog::record($request->pegawai_id ?? ($old['pegawai_id'] ?? null), 'Persetujuan Menjadi Tenaga Teknis', 'Ubah', $old, $data);
            return response()->json(['status' => 'success']);
        }
        $data['created_at'] = now();
        DB::table('ppn_pegawai')->insert($data);
        ActivityLog::record($request->pegawai_id ?? null, 'Persetujuan Menjadi Tenaga Teknis', 'Tambah', null, $data);
        return response()->json(['status' => 'success']);
    }

    public function destroy($id)
    {
        $row = DB::table('ppn_pegawai')->where('id', $id)->first();
        if ($row) {
            foreach (['sk_file','sk_lainnya_file'] as $f) {
                if ($row->$f) Storage::disk('public')->delete($row->$f);
            }
        }
                ActivityLog::record($row->pegawai_id ?? null, 'Persetujuan Menjadi Tenaga Teknis', 'Hapus', (array)$row, null);
        DB::table('ppn_pegawai')->where('id', $id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Data PPN berhasil dihapus']);
    }
}
