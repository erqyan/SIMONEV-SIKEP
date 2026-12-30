<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TugasBelajarController extends Controller
{
    private array $fields = [
        'tipe','tanggal_pengajuan','tingkat_pendidikan','jurusan','perguruan_tinggi',
        'tanggal_mulai','tanggal_selesai','jabatan_penandatangan_st','nomor_st_belajar',
        'status','tanggal_st_belajar'
    ];

    public function indexData(Request $request)
    {
        $q = DB::table('tugas_belajar_pegawai');
        if ($request->filled('pegawai_id')) $q->where('pegawai_id', $request->pegawai_id);
        else return response()->json([]);
        return response()->json($q->orderBy('id')->get());
    }

    public function store(Request $request)
    {
        $data = ['pegawai_id' => $request->pegawai_id];
        foreach ($this->fields as $f) { $data[$f] = $request->input($f); }
        foreach (['dokumen_st_belajar_file','dokumen_makalah_file'] as $file) {
            if ($request->hasFile($file)) {
                $data[$file] = $request->file($file)->store('tugas-belajar', 'public');
            }
        }
        if ($request->tugas_belajar_id) {
            $data['updated_at'] = now();
            DB::table('tugas_belajar_pegawai')->where('id', $request->tugas_belajar_id)->update($data);
            return response()->json(['status' => 'success']);
        }
        $data['created_at'] = now();
        DB::table('tugas_belajar_pegawai')->insert($data);
        return response()->json(['status' => 'success']);
    }

    public function destroy($id)
    {
        $row = DB::table('tugas_belajar_pegawai')->where('id', $id)->first();
        if ($row) {
            foreach (['dokumen_st_belajar_file','dokumen_makalah_file'] as $f) {
                if ($row->$f) Storage::disk('public')->delete($row->$f);
            }
        }
        DB::table('tugas_belajar_pegawai')->where('id', $id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Data berhasil dihapus']);
    }
}
