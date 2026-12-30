<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Support\ActivityLog;

class LhkpController extends Controller
{
    private array $fields = ['tahun','status_pelaporan','tanggal_kirim_laporan'];

    public function indexData(Request $request)
    {
        $q = DB::table('lhkp_pegawai');
        $ids = $request->input('pegawai_ids', $request->input('pegawai_id'));
        if (is_string($ids)) $ids = array_filter(explode(',', $ids));
        if (is_array($ids)) $ids = array_values(array_filter($ids, fn($v)=>$v!==null && $v!==''));
        if (empty($ids)) return response()->json([]);
        $q->whereIn('pegawai_id', $ids);
        return response()->json($q->orderBy('id', 'desc')->get());
    }

    public function store(Request $request)
    {
        $data = ['pegawai_id' => $request->pegawai_id];
        foreach ($this->fields as $f) { $data[$f] = $request->input($f); }
        if ($request->hasFile('dokumen_lhkp_file')) {
            $data['dokumen_lhkp_file'] = $request->file('dokumen_lhkp_file')->store('lhkp', 'public');
        }
        if ($request->lhkp_id) {
            $old = (array) DB::table('lhkp_pegawai')->where('id', $request->lhkp_id)->first();
            $data['updated_at'] = now();
            DB::table('lhkp_pegawai')->where('id', $request->lhkp_id)->update($data);
            ActivityLog::record($request->pegawai_id ?? ($old['pegawai_id'] ?? null), 'LHKP', 'Ubah', $old, $data);
            return response()->json(['status' => 'success']);
        }
        $data['created_at'] = now();
        DB::table('lhkp_pegawai')->insert($data);
        ActivityLog::record($request->pegawai_id ?? null, 'LHKP', 'Tambah', null, $data);
        return response()->json(['status' => 'success']);
    }

    public function destroy($id)
    {
        $row = DB::table('lhkp_pegawai')->where('id', $id)->first();
        if ($row && $row->dokumen_lhkp_file) Storage::disk('public')->delete($row->dokumen_lhkp_file);
                ActivityLog::record($row->pegawai_id ?? null, 'LHKP', 'Hapus', (array)$row, null);
        DB::table('lhkp_pegawai')->where('id', $id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Data berhasil dihapus']);
    }
}
