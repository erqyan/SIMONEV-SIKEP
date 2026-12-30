<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class NipController extends Controller
{
    public function indexData(Request $request)
    {
        $q = DB::table('nip_pegawai');
        if ($request->filled('pegawai_id')) $q->where('pegawai_id', $request->pegawai_id);
        else return response()->json([]);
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
            $data['updated_at'] = now();
            DB::table('nip_pegawai')->where('id', $request->nip_id)->update($data);
            return response()->json(['status' => 'success']);
        }
        $data['created_at'] = now();
        DB::table('nip_pegawai')->insert($data);
        return response()->json(['status' => 'success']);
    }

    public function destroy($id)
    {
        $row = DB::table('nip_pegawai')->where('id', $id)->first();
        if ($row && $row->sk_file) Storage::disk('public')->delete($row->sk_file);
        DB::table('nip_pegawai')->where('id', $id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Data NIP berhasil dihapus']);
    }
}
