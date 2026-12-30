<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PelatihanController extends Controller
{
    private array $fields = [
        'jalur_pelatihan','nama_pelatihan','instansi_penyelenggara','nomor_sertifikat',
        'tanggal_sertifikat','jumlah_jam','tahun_pelatihan','tempat_pelaksanaan','biaya'
    ];

    public function indexData(Request $request)
    {
        $q = DB::table('pelatihan_pegawai');
        if ($request->filled('pegawai_id')) $q->where('pegawai_id', $request->pegawai_id);
        else return response()->json([]);
        return response()->json($q->orderBy('id')->get());
    }

    public function store(Request $request)
    {
        $data = ['pegawai_id' => $request->pegawai_id];
        foreach ($this->fields as $f) { $data[$f] = $request->input($f); }
        foreach (['dokumen_sertifikat_file','dokumen_surat_tugas_file','dokumen_lainnya_file'] as $file) {
            if ($request->hasFile($file)) {
                $data[$file] = $request->file($file)->store('pelatihan', 'public');
            }
        }
        if ($request->pelatihan_id) {
            $data['updated_at'] = now();
            DB::table('pelatihan_pegawai')->where('id', $request->pelatihan_id)->update($data);
            return response()->json(['status' => 'success']);
        }
        $data['created_at'] = now();
        DB::table('pelatihan_pegawai')->insert($data);
        return response()->json(['status' => 'success']);
    }

    public function destroy($id)
    {
        $row = DB::table('pelatihan_pegawai')->where('id', $id)->first();
        if ($row) {
            foreach (['dokumen_sertifikat_file','dokumen_surat_tugas_file','dokumen_lainnya_file'] as $f) {
                if ($row->$f) Storage::disk('public')->delete($row->$f);
            }
        }
        DB::table('pelatihan_pegawai')->where('id', $id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Data berhasil dihapus']);
    }
}
