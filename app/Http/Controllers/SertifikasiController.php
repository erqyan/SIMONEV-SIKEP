<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SertifikasiController extends Controller
{
    private array $fields = [
        'jenis_sertifikasi','nama_sertifikasi','instansi_penyelenggara','nomor_sertifikat',
        'tanggal_sertifikat','masa_berlaku_tahun','tanggal_berakhir','level_kualifikasi'
    ];

    public function indexData(Request $request)
    {
        $q = DB::table('sertifikasi_pegawai');
        if ($request->filled('pegawai_id')) $q->where('pegawai_id', $request->pegawai_id);
        else return response()->json([]);
        return response()->json($q->orderBy('id')->get());
    }

    public function store(Request $request)
    {
        $data = ['pegawai_id' => $request->pegawai_id];
        foreach ($this->fields as $f) { $data[$f] = $request->input($f); }
        foreach (['dokumen_sertifikat_file','dokumen_kartu_file'] as $file) {
            if ($request->hasFile($file)) {
                $data[$file] = $request->file($file)->store('sertifikasi', 'public');
            }
        }
        if ($request->sertifikasi_id) {
            $data['updated_at'] = now();
            DB::table('sertifikasi_pegawai')->where('id', $request->sertifikasi_id)->update($data);
            return response()->json(['status' => 'success']);
        }
        $data['created_at'] = now();
        DB::table('sertifikasi_pegawai')->insert($data);
        return response()->json(['status' => 'success']);
    }

    public function destroy($id)
    {
        $row = DB::table('sertifikasi_pegawai')->where('id', $id)->first();
        if ($row) {
            foreach (['dokumen_sertifikat_file','dokumen_kartu_file'] as $f) {
                if ($row->$f) Storage::disk('public')->delete($row->$f);
            }
        }
        DB::table('sertifikasi_pegawai')->where('id', $id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Data berhasil dihapus']);
    }
}
