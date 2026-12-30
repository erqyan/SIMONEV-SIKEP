<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class LhkpController extends Controller
{
    private array $fields = ['tahun','status_pelaporan','tanggal_kirim_laporan'];

    public function indexData(Request $request)
    {
        $q = DB::table('lhkp_pegawai');
        if ($request->filled('pegawai_id')) $q->where('pegawai_id', $request->pegawai_id);
        else return response()->json([]);
        return response()->json($q->orderBy('id', 'desc')->get());
    }

    public function store(Request $request)
    {
        $data = ['pegawai_id' => $request->pegawai_id];
        foreach ($this->fields as $f) { $data[$f] = $request->input($f); }
        if ($request->hasFile('dokumen_lhkp_file')) {
            $data['dokumen_lhkp_file'] = $request->file('dokumen_lhkp_file')->store('lhkp', 'public');
        }
        if ($request->lhkp_id) {
            $data['updated_at'] = now();
            DB::table('lhkp_pegawai')->where('id', $request->lhkp_id)->update($data);
            return response()->json(['status' => 'success']);
        }
        $data['created_at'] = now();
        DB::table('lhkp_pegawai')->insert($data);
        return response()->json(['status' => 'success']);
    }

    public function destroy($id)
    {
        $row = DB::table('lhkp_pegawai')->where('id', $id)->first();
        if ($row && $row->dokumen_lhkp_file) Storage::disk('public')->delete($row->dokumen_lhkp_file);
        DB::table('lhkp_pegawai')->where('id', $id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Data berhasil dihapus']);
    }
}
