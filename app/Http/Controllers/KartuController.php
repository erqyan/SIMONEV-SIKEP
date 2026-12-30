<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Support\ActivityLog;

class KartuController extends Controller
{
    public function indexData(Request $request)
    {
        $q = DB::table('kartu_pegawai');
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
            'jenis_kartu' => $request->jenis_kartu,
            'no_kartu' => $request->no_kartu,
            'keterangan' => $request->keterangan,
        ];

        if ($request->hasFile('file_kartu')) {
            $path = $request->file('file_kartu')->store('kartu', 'public');
            $data['file_kartu'] = $path;
        }

        if ($request->kartu_id) {
            $old = (array) DB::table('kartu_pegawai')->where('id', $request->kartu_id)->first();
            $data['updated_at'] = now();
            DB::table('kartu_pegawai')->where('id', $request->kartu_id)->update($data);
            ActivityLog::record($request->pegawai_id ?? ($old['pegawai_id'] ?? null), 'Kartu Identitas', 'Ubah', $old, $data);
            return response()->json(['status' => 'success']);
        }

        $data['created_at'] = now();
        DB::table('kartu_pegawai')->insert($data);
        ActivityLog::record($request->pegawai_id ?? null, 'Kartu Identitas', 'Tambah', null, $data);
        return response()->json(['status' => 'success']);
    }

    public function destroy($id)
    {
        $row = DB::table('kartu_pegawai')->where('id', $id)->first();
        if ($row && $row->file_kartu) {
            Storage::disk('public')->delete($row->file_kartu);
        }
                ActivityLog::record($row->pegawai_id ?? null, 'Kartu Identitas', 'Hapus', (array)$row, null);
        DB::table('kartu_pegawai')->where('id', $id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Kartu berhasil dihapus']);
    }
}
