<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Support\ActivityLog;

class NipController extends Controller
{
    public function indexData(Request $request)
    {
        $q = DB::table('nip_pegawai');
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
            'nip_baru' => $request->nip_baru,
            'tanggal_sk' => $request->tanggal_sk,
            'jenis_nip' => $request->jenis_nip,
            'alasan_perubahan' => $request->alasan_perubahan,
            'no_sk' => $request->no_sk,
            'tmt_nip_baru' => $request->tmt_nip_baru,
        ];
        if ($request->hasFile('sk_file')) {
            $data['sk_file'] = $request->file('sk_file')->store('nip', 'public');
        }
        if ($request->nip_id) {
            $old = (array) DB::table('nip_pegawai')->where('id', $request->nip_id)->first();
            $data['updated_at'] = now();
            DB::table('nip_pegawai')->where('id', $request->nip_id)->update($data);
            ActivityLog::record($request->pegawai_id ?? ($old['pegawai_id'] ?? null), 'Perubahan NIP', 'Ubah', $old, $data);
            return response()->json(['status' => 'success']);
        }
        $data['created_at'] = now();
        DB::table('nip_pegawai')->insert($data);
        ActivityLog::record($request->pegawai_id ?? null, 'Perubahan NIP', 'Tambah', null, $data);
        return response()->json(['status' => 'success']);
    }

    public function destroy($id)
    {
        $row = DB::table('nip_pegawai')->where('id', $id)->first();
        if ($row && $row->sk_file) Storage::disk('public')->delete($row->sk_file);
                ActivityLog::record($row->pegawai_id ?? null, 'Perubahan NIP', 'Hapus', (array)$row, null);
        DB::table('nip_pegawai')->where('id', $id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Data NIP berhasil dihapus']);
    }
}
