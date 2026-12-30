<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Support\ActivityLog;

class PendidikanController extends Controller
{
    private array $fields = [
        'flag_pendidikan','tingkat_pendidikan','tahun_lulus','negara','nama_sekolah',
        'nomor_ijazah','nama_kepala','tanggal_ijazah','nomor_surat_gelar_bkn','tanggal_pencantuman_gelar'
    ];

    public function indexData(Request $request)
    {
        $q = DB::table('pendidikan_pegawai');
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
        foreach (['dokumen_ijazah_file','dokumen_gelar_file'] as $f) {
            if ($request->hasFile($f)) $data[$f] = $request->file($f)->store('pendidikan', 'public');
        }
        if ($request->pendidikan_id) {
            $old = (array) DB::table('pendidikan_pegawai')->where('id', $request->pendidikan_id)->first();
            $data['updated_at'] = now();
            DB::table('pendidikan_pegawai')->where('id', $request->pendidikan_id)->update($data);
            ActivityLog::record($request->pegawai_id ?? ($old['pegawai_id'] ?? null), 'Pendidikan', 'Ubah', $old, $data);
            return response()->json(['status' => 'success']);
        }
        $data['created_at'] = now();
        DB::table('pendidikan_pegawai')->insert($data);
        ActivityLog::record($request->pegawai_id ?? null, 'Pendidikan', 'Tambah', null, $data);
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
                ActivityLog::record($row->pegawai_id ?? null, 'Pendidikan', 'Hapus', (array)$row, null);
        DB::table('pendidikan_pegawai')->where('id', $id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Data pendidikan berhasil dihapus']);
    }
}
