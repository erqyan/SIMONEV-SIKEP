<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Support\ActivityLog;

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
        $ids = $request->input('pegawai_ids', $request->input('pegawai_id'));
        if (is_string($ids)) $ids = array_filter(explode(',', $ids));
        if (is_array($ids)) $ids = array_values(array_filter($ids, fn($v)=>$v!==null && $v!==''));
        if (empty($ids)) return response()->json([]);
        $q->whereIn('pegawai_id', $ids);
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
            $old = (array) DB::table('tugas_belajar_pegawai')->where('id', $request->tugas_belajar_id)->first();
            $data['updated_at'] = now();
            DB::table('tugas_belajar_pegawai')->where('id', $request->tugas_belajar_id)->update($data);
            ActivityLog::record($request->pegawai_id ?? ($old['pegawai_id'] ?? null), 'Tugas Belajar', 'Ubah', $old, $data);
            return response()->json(['status' => 'success']);
        }
        $data['created_at'] = now();
        DB::table('tugas_belajar_pegawai')->insert($data);
        ActivityLog::record($request->pegawai_id ?? null, 'Tugas Belajar', 'Tambah', null, $data);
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
                ActivityLog::record($row->pegawai_id ?? null, 'Tugas Belajar', 'Hapus', (array)$row, null);
        DB::table('tugas_belajar_pegawai')->where('id', $id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Data berhasil dihapus']);
    }
}
