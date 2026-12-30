<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PendidikanController extends Controller
{
    private array $fields = [
        'flag_pendidikan','tingkat_pendidikan','tahun_lulus','negara','nama_sekolah',
        'nomor_ijazah','nama_kepala','tanggal_ijazah','nomor_surat_gelar_bkn','tanggal_pencantuman_gelar'
    ];

    public function indexData(Request $request)
    {
        $q = DB::table('pendidikan_pegawai');
        if ($request->filled('pegawai_id')) $q->where('pegawai_id', $request->pegawai_id);
        else return response()->json([]);
        return response()->json($q->orderBy('id')->get());
    }

    public function store(Request $request)
    {
        $data = ['pegawai_id' => $request->pegawai_id];
        foreach ($this->fields as $f) { $data[$f] = $request->input($f); }
        foreach (['dokumen_ijazah_file','dokumen_gelar_file'] as $f) {
            if ($request->hasFile($f)) $data[$f] = $request->file($f)->store('pendidikan', 'public');
        }
        if ($request->pendidikan_id) {
            $data['updated_at'] = now();
            DB::table('pendidikan_pegawai')->where('id', $request->pendidikan_id)->update($data);
            return response()->json(['status' => 'success']);
        }
        $data['created_at'] = now();
        DB::table('pendidikan_pegawai')->insert($data);
        return response()->json(['status' => 'success']);
    }

    public function destroy($id)
    {
        $row = DB::table('pendidikan_pegawai')->where('id', $id)->first();
        if ($row) {
            foreach (['dokumen_ijazah_file','dokumen_gelar_file'] as $f) {
                if ($row->$f) Storage::disk('public')->delete($row->$f);
            }
        }
        DB::table('pendidikan_pegawai')->where('id', $id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Data pendidikan berhasil dihapus']);
    }
}
