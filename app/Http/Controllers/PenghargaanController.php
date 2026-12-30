<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PenghargaanController extends Controller
{
    private array $fields = [
        'nama_tanda_jasa','nama_penghargaan','tahun','negara','nomor_sk','tanggal_sk','nomor_urut'
    ];

    public function indexData(Request $request)
    {
        $q = DB::table('penghargaan_pegawai');
        if ($request->filled('pegawai_id')) $q->where('pegawai_id', $request->pegawai_id);
        else return response()->json([]);
        return response()->json($q->orderBy('id', 'desc')->get());
    }

    public function store(Request $request)
    {
        $data = ['pegawai_id' => $request->pegawai_id];
        foreach ($this->fields as $f) { $data[$f] = $request->input($f); }
        if ($request->hasFile('sertifikat_file')) {
            $data['sertifikat_file'] = $request->file('sertifikat_file')->store('penghargaan', 'public');
        }
        if ($request->penghargaan_id) {
            $data['updated_at'] = now();
            DB::table('penghargaan_pegawai')->where('id', $request->penghargaan_id)->update($data);
            return response()->json(['status' => 'success']);
        }
        $data['created_at'] = now();
        DB::table('penghargaan_pegawai')->insert($data);
        return response()->json(['status' => 'success']);
    }

    public function destroy($id)
    {
        $row = DB::table('penghargaan_pegawai')->where('id', $id)->first();
        if ($row && $row->sertifikat_file) Storage::disk('public')->delete($row->sertifikat_file);
        DB::table('penghargaan_pegawai')->where('id', $id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Data berhasil dihapus']);
    }
}
