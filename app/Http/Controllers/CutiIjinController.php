<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Support\ActivityLog;

class CutiIjinController extends Controller
{
    private array $fields = [
        'jenis_cuti_ijin','tanggal_mulai','tanggal_selesai','jumlah_hari','alasan','nomor_sk','tanggal_sk'
    ];

    public function indexData(Request $request)
    {
        $q = DB::table('cuti_ijin_pegawai');
        $ids = $request->input('pegawai_ids', $request->input('pegawai_id'));
        if (is_string($ids)) $ids = array_filter(explode(',', $ids));
        if (is_array($ids)) $ids = array_values(array_filter($ids, fn($v)=>$v!==null && $v!==''));
        if (empty($ids)) return response()->json([]);
        $q->whereIn('pegawai_id', $ids);
        return response()->json($q->orderBy('id', 'desc')->get());
    }

    public function store(Request $request)
    {
        $data = ['pegawai_id' => $request->pegawai_id];
        foreach ($this->fields as $f) { $data[$f] = $request->input($f); }
        foreach (['dokumen_sk_file','dokumen_pendukung_file'] as $file) {
            if ($request->hasFile($file)) {
                $data[$file] = $request->file($file)->store('cuti-ijin', 'public');
            }
        }
        if ($request->cuti_ijin_id) {
            $old = (array) DB::table('cuti_ijin_pegawai')->where('id', $request->cuti_ijin_id)->first();
            $data['updated_at'] = now();
            DB::table('cuti_ijin_pegawai')->where('id', $request->cuti_ijin_id)->update($data);
            ActivityLog::record($request->pegawai_id ?? ($old['pegawai_id'] ?? null), 'Cuti/Ijin', 'Ubah', $old, $data);
            return response()->json(['status' => 'success']);
        }
        $data['created_at'] = now();
        DB::table('cuti_ijin_pegawai')->insert($data);
        ActivityLog::record($request->pegawai_id ?? null, 'Cuti/Ijin', 'Tambah', null, $data);
        return response()->json(['status' => 'success']);
    }

    public function destroy($id)
    {
        $row = DB::table('cuti_ijin_pegawai')->where('id', $id)->first();
        if ($row) {
            foreach (['dokumen_sk_file','dokumen_pendukung_file'] as $f) {
                if ($row->$f) Storage::disk('public')->delete($row->$f);
            }
        }
                ActivityLog::record($row->pegawai_id ?? null, 'Cuti/Ijin', 'Hapus', (array)$row, null);
        DB::table('cuti_ijin_pegawai')->where('id', $id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Data berhasil dihapus']);
    }
}
