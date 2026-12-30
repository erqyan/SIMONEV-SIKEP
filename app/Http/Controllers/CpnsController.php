<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CpnsController extends Controller
{
    private array $fields = [
        'jenis_nip','nip','tahun','tmt','status','kelompok_jabatan','lokasi','unit_kerja','jabatan','pejabat_sk',
        'nomor_sk_cpns','nomor_persetujuan_teknis','tingkat_pendidikan','jenis_pangkat','golongan_cpns','gaji_pokok',
        'jabatan_ttd_sk','tanggal_sk_cpns','masa_kerja','tanggal_persetujuan_teknis','tmt_spmt','nomor_spmt','tanggal_spmt',
        'pejabat_spmt','tmt_sk','kppn','lokasi_taspen','masa_kerja_fiktif','masa_kerja_honor','masa_kerja_swasta'
    ];

    public function indexData(Request $request)
    {
        $q = DB::table('cpns_pegawai');
        if ($request->filled('pegawai_id')) $q->where('pegawai_id', $request->pegawai_id);
        else return response()->json([]);
        return response()->json($q->orderBy('id')->get());
    }

    public function store(Request $request)
    {
        $data = ['pegawai_id' => $request->pegawai_id];
        foreach ($this->fields as $f) { $data[$f] = $request->input($f); }
        foreach (['sk_cpns_file','dok_persetujuan_teknis_file'] as $f) {
            if ($request->hasFile($f)) $data[$f] = $request->file($f)->store('cpns', 'public');
        }
        if ($request->cpns_id) {
            $data['updated_at'] = now();
            DB::table('cpns_pegawai')->where('id', $request->cpns_id)->update($data);
            return response()->json(['status' => 'success']);
        }
        $data['created_at'] = now();
        DB::table('cpns_pegawai')->insert($data);
        return response()->json(['status' => 'success']);
    }

    public function destroy($id)
    {
        $row = DB::table('cpns_pegawai')->where('id', $id)->first();
        if ($row) {
            foreach (['sk_cpns_file','dok_persetujuan_teknis_file'] as $f) {
                if ($row->$f) Storage::disk('public')->delete($row->$f);
            }
        }
        DB::table('cpns_pegawai')->where('id', $id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Data CPNS berhasil dihapus']);
    }
}
