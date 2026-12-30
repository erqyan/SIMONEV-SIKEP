<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PerubahanNamaController extends Controller
{
    public function indexData(Request $request)
    {
        $q = DB::table('perubahan_nama_pegawai');
        if ($request->filled('pegawai_id')) $q->where('pegawai_id', $request->pegawai_id);
        else return response()->json([]);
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
            $data['updated_at'] = now();
            DB::table('perubahan_nama_pegawai')->where('id', $request->perubahan_nama_id)->update($data);
            return response()->json(['status' => 'success']);
        }
        $data['created_at'] = now();
        DB::table('perubahan_nama_pegawai')->insert($data);
        return response()->json(['status' => 'success']);
    }

    public function destroy($id)
    {
        $row = DB::table('perubahan_nama_pegawai')->where('id', $id)->first();
        if ($row && $row->sk_file) Storage::disk('public')->delete($row->sk_file);
        DB::table('perubahan_nama_pegawai')->where('id', $id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Data perubahan nama berhasil dihapus']);
    }
}
