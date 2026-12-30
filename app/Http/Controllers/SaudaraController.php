<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SaudaraController extends Controller
{
    public function indexData(Request $request)
    {
        $q = DB::table('saudara_pegawai');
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
            'jenis_kelamin' => $request->jenis_kelamin,
            'agama' => $request->agama,
            'no_hp' => $request->no_hp,
            'nik' => $request->nik,
        ];
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('saudara', 'public');
        }
        if ($request->saudara_id) {
            $data['updated_at'] = now();
            DB::table('saudara_pegawai')->where('id', $request->saudara_id)->update($data);
            return response()->json(['status' => 'success']);
        }
        $data['created_at'] = now();
        DB::table('saudara_pegawai')->insert($data);
        return response()->json(['status' => 'success']);
    }

    public function destroy($id)
    {
        $row = DB::table('saudara_pegawai')->where('id', $id)->first();
        if ($row && $row->foto) Storage::disk('public')->delete($row->foto);
        DB::table('saudara_pegawai')->where('id', $id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Data saudara berhasil dihapus']);
    }
}
