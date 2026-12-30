<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Support\ActivityLog;

class PerubahanNamaController extends Controller
{
    public function indexData(Request $request)
    {
        $q = DB::table('perubahan_nama_pegawai');
        $ids = $request->input('pegawai_ids', $request->input('pegawai_id'));
        if (is_string($ids)) $ids = array_filter(explode(',', $ids));
        if (is_array($ids)) $ids = array_values(array_filter($ids, fn($v)=>$v!==null && $v!==''));
        if (empty($ids)) return response()->json([]);
        $q->whereIn('pegawai_id', $ids);
        return response()->json($q->orderBy('id')->get());
    }

    public function store(Request $request)
    {
        $data = [
            'pegawai_id' => $request->pegawai_id,
            'nama_lama' => $request->nama_lama,
            'nama_baru' => $request->nama_baru,
            'no_sk' => $request->no_sk,
            'tanggal_sk' => $request->tanggal_sk,
            'tmt_nama_baru' => $request->tmt_nama_baru,
        ];
        if ($request->hasFile('sk_file')) {
            $data['sk_file'] = $request->file('sk_file')->store('perubahan-nama', 'public');
        }
        if ($request->perubahan_nama_id) {
            $old = (array) DB::table('perubahan_nama_pegawai')->where('id', $request->perubahan_nama_id)->first();
            $data['updated_at'] = now();
            DB::table('perubahan_nama_pegawai')->where('id', $request->perubahan_nama_id)->update($data);
            ActivityLog::record($request->pegawai_id ?? ($old['pegawai_id'] ?? null), 'Perubahan Nama', 'Ubah', $old, $data);
            return response()->json(['status' => 'success']);
        }
        $data['created_at'] = now();
        DB::table('perubahan_nama_pegawai')->insert($data);
        ActivityLog::record($request->pegawai_id ?? null, 'Perubahan Nama', 'Tambah', null, $data);
        return response()->json(['status' => 'success']);
    }

    public function destroy($id)
    {
        $row = DB::table('perubahan_nama_pegawai')->where('id', $id)->first();
        if ($row && $row->sk_file) Storage::disk('public')->delete($row->sk_file);
                ActivityLog::record($row->pegawai_id ?? null, 'Perubahan Nama', 'Hapus', (array)$row, null);
        DB::table('perubahan_nama_pegawai')->where('id', $id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Data perubahan nama berhasil dihapus']);
    }
}
