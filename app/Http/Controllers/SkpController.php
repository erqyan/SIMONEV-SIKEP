<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SkpController extends Controller
{
    private array $fields = [
        'tahun_skp','predikat','nilai_kinerja','pejabat_penilai','nip_pejabat_penilai',
        'jabatan_pejabat_penilai','pejabat_atasan_penilai','periode_mulai','periode_selesai'
    ];

    public function indexData(Request $request)
    {
        $q = DB::table('skp_pegawai');
        if ($request->filled('pegawai_id')) $q->where('pegawai_id', $request->pegawai_id);
        else return response()->json([]);
        return response()->json($q->orderBy('id', 'desc')->get());
    }

    public function store(Request $request)
    {
        $data = ['pegawai_id' => $request->pegawai_id];
        foreach ($this->fields as $f) { $data[$f] = $request->input($f); }
        foreach (['dokumen_skp_file','dokumen_periodik_file'] as $file) {
            if ($request->hasFile($file)) {
                $data[$file] = $request->file($file)->store('skp', 'public');
            }
        }
        if ($request->skp_id) {
            $data['updated_at'] = now();
            DB::table('skp_pegawai')->where('id', $request->skp_id)->update($data);
            return response()->json(['status' => 'success']);
        }
        $data['created_at'] = now();
        DB::table('skp_pegawai')->insert($data);
        return response()->json(['status' => 'success']);
    }

    public function destroy($id)
    {
        $row = DB::table('skp_pegawai')->where('id', $id)->first();
        if ($row) {
            foreach (['dokumen_skp_file','dokumen_periodik_file'] as $f) {
                if ($row->$f) Storage::disk('public')->delete($row->$f);
            }
        }
        DB::table('skp_pegawai')->where('id', $id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Data berhasil dihapus']);
    }
}
