<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PangkatController extends Controller
{
    private array $fields = [
        'nomor_sk','jenis_pangkat','nomor_persetujuan','tanggal_persetujuan_teknis','tingkat_pendidikan',
        'tmt_golongan','golongan_ruang','masa_kerja_tahun','masa_kerja_bulan','tanggal_sk_pangkat',
        'gaji_pokok','jabatan_penanda'
    ];

    public function indexData(Request $request)
    {
        $q = DB::table('pangkat_pegawai');
        if ($request->filled('pegawai_id')) $q->where('pegawai_id', $request->pegawai_id);
        else return response()->json([]);
        return response()->json($q->orderBy('id')->get());
    }

    public function store(Request $request)
    {
        $data = ['pegawai_id' => $request->pegawai_id];
        foreach ($this->fields as $f) { $data[$f] = $request->input($f); }
        foreach (['sk_pangkat_file','dok_persetujuan_teknis_file'] as $f) {
            if ($request->hasFile($f)) $data[$f] = $request->file($f)->store('pangkat', 'public');
        }
        if ($request->pangkat_id) {
            $data['updated_at'] = now();
            DB::table('pangkat_pegawai')->where('id', $request->pangkat_id)->update($data);
            return response()->json(['status' => 'success']);
        }
        $data['created_at'] = now();
        DB::table('pangkat_pegawai')->insert($data);
        return response()->json(['status' => 'success']);
    }

    public function destroy($id)
    {
        $row = DB::table('pangkat_pegawai')->where('id', $id)->first();
        if ($row) {
            foreach (['sk_pangkat_file','dok_persetujuan_teknis_file'] as $f) {
                if ($row->$f) Storage::disk('public')->delete($row->$f);
            }
        }
        DB::table('pangkat_pegawai')->where('id', $id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Data pangkat berhasil dihapus']);
    }
}
