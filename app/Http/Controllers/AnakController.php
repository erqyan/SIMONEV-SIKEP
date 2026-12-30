<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AnakController extends Controller
{
    public function indexData(Request $request)
    {
        $q = DB::table('anak_pegawai');
        if ($request->filled('pegawai_id')) $q->where('pegawai_id', $request->pegawai_id);
        else return response()->json([]);
        return response()->json($q->orderBy('id')->get());
    }

    public function store(Request $request)
    {
        $data = [
            'pegawai_id' => $request->pegawai_id,
            'hubungan_keluarga' => $request->hubungan_keluarga,
            'anak_ke' => $request->anak_ke,
            'pekerjaan' => $request->pekerjaan,
            'nama' => $request->nama,
            'berhak_tunjangan' => $request->berhak_tunjangan,
            'status_perkawinan' => $request->status_perkawinan,
            'masih_hidup' => $request->masih_hidup,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'agama' => $request->agama,
            'nik' => $request->nik,
            'pendidikan_terakhir' => $request->pendidikan_terakhir,
        ];

        foreach (['akta_lahir','foto_anak'] as $f) {
            if ($request->hasFile($f)) {
                $data[$f] = $request->file($f)->store('anak', 'public');
            }
        }

        if ($request->anak_id) {
            $data['updated_at'] = now();
            DB::table('anak_pegawai')->where('id', $request->anak_id)->update($data);
            return response()->json(['status' => 'success']);
        }

        $data['created_at'] = now();
        DB::table('anak_pegawai')->insert($data);
        return response()->json(['status' => 'success']);
    }

    public function destroy($id)
    {
        $row = DB::table('anak_pegawai')->where('id', $id)->first();
        if ($row) {
            foreach (['akta_lahir','foto_anak'] as $f) {
                if ($row->$f) Storage::disk('public')->delete($row->$f);
            }
        }
        DB::table('anak_pegawai')->where('id', $id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Data anak berhasil dihapus']);
    }
}
