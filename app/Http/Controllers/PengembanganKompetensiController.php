<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PengembanganKompetensiController extends Controller
{
    private array $fields = ['jenis_kegiatan','uraian','tahun','status'];

    public function indexData(Request $request)
    {
        $q = DB::table('pengembangan_kompetensi_pegawai');
        if ($request->filled('pegawai_id')) $q->where('pegawai_id', $request->pegawai_id);
        else return response()->json([]);
        return response()->json($q->orderBy('id')->get());
    }

    public function store(Request $request)
    {
        $data = ['pegawai_id' => $request->pegawai_id];
        foreach ($this->fields as $f) { $data[$f] = $request->input($f); }
        if ($request->hasFile('bukti_dokumen_file')) {
            $data['bukti_dokumen_file'] = $request->file('bukti_dokumen_file')->store('pengembangan-kompetensi', 'public');
        }
        if ($request->pengembangan_id) {
            $data['updated_at'] = now();
            DB::table('pengembangan_kompetensi_pegawai')->where('id', $request->pengembangan_id)->update($data);
            return response()->json(['status' => 'success']);
        }
        $data['created_at'] = now();
        DB::table('pengembangan_kompetensi_pegawai')->insert($data);
        return response()->json(['status' => 'success']);
    }

    public function destroy($id)
    {
        $row = DB::table('pengembangan_kompetensi_pegawai')->where('id', $id)->first();
        if ($row && $row->bukti_dokumen_file) Storage::disk('public')->delete($row->bukti_dokumen_file);
        DB::table('pengembangan_kompetensi_pegawai')->where('id', $id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Data berhasil dihapus']);
    }
}
