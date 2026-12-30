<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class KgbController extends Controller
{
    private array $fields = [
        'jenis_kgb','nomor_sk_kgb','tanggal_sk_kgb','nomor_pertek_bkn','tanggal_pertek_bkn','tmt_kgb',
        'masa_kerja_tahun','masa_kerja_bulan','golongan_ruang','gaji_pokok','peraturan','besaran_gaji'
    ];

    public function indexData(Request $request)
    {
        $q = DB::table('kgb_pegawai');
        if ($request->filled('pegawai_id')) $q->where('pegawai_id', $request->pegawai_id);
        else return response()->json([]);
        return response()->json($q->orderBy('id')->get());
    }

    public function store(Request $request)
    {
        $data = ['pegawai_id' => $request->pegawai_id];
        foreach ($this->fields as $f) { $data[$f] = $request->input($f); }
        foreach (['sk_kgb_file','pertek_bkn_file','sk_lainnya_file'] as $f) {
            if ($request->hasFile($f)) $data[$f] = $request->file($f)->store('kgb', 'public');
        }
        if ($request->kgb_id) {
            $data['updated_at'] = now();
            DB::table('kgb_pegawai')->where('id', $request->kgb_id)->update($data);
            return response()->json(['status' => 'success']);
        }
        $data['created_at'] = now();
        DB::table('kgb_pegawai')->insert($data);
        return response()->json(['status' => 'success']);
    }

    public function destroy($id)
    {
        $row = DB::table('kgb_pegawai')->where('id', $id)->first();
        if ($row) {
            foreach (['sk_kgb_file','pertek_bkn_file','sk_lainnya_file'] as $f) {
                if ($row->$f) Storage::disk('public')->delete($row->$f);
            }
        }
        DB::table('kgb_pegawai')->where('id', $id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Data KGB berhasil dihapus']);
    }
}
