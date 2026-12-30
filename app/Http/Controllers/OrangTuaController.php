<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class OrangTuaController extends Controller
{
    public function indexData(Request $request)
    {
        $q = DB::table('orangtua_pegawai');
        if ($request->filled('pegawai_id')) $q->where('pegawai_id', $request->pegawai_id);
        else return response()->json([]);
        return response()->json($q->orderBy('id')->get());
    }

    public function store(Request $request)
    {
        $data = [
            'pegawai_id' => $request->pegawai_id,
            'hubungan_keluarga' => $request->hubungan_keluarga,
            'pekerjaan' => $request->pekerjaan,
            'nama' => $request->nama,
            'masih_hidup' => $request->masih_hidup,
            'status_perkawinan' => $request->status_perkawinan,
            'tanggal_menikah' => $request->tanggal_menikah,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'no_hp' => $request->no_hp,
            'nik' => $request->nik,
            'agama' => $request->agama,
        ];
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('orangtua', 'public');
        }
        if ($request->ortu_id) {
            $data['updated_at'] = now();
            DB::table('orangtua_pegawai')->where('id', $request->ortu_id)->update($data);
            return response()->json(['status' => 'success']);
        }
        $data['created_at'] = now();
        DB::table('orangtua_pegawai')->insert($data);
        return response()->json(['status' => 'success']);
    }

    public function destroy($id)
    {
        $row = DB::table('orangtua_pegawai')->where('id', $id)->first();
        if ($row && $row->foto) Storage::disk('public')->delete($row->foto);
        DB::table('orangtua_pegawai')->where('id', $id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Data orang tua berhasil dihapus']);
    }
}
