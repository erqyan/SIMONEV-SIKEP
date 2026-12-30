<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Support\ActivityLog;

class PengembanganKompetensiController extends Controller
{
    private array $fields = ['jenis_kegiatan','uraian','tahun','status'];

    public function indexData(Request $request)
    {
        $q = DB::table('pengembangan_kompetensi_pegawai');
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
        if ($request->hasFile('bukti_dokumen_file')) {
            $data['bukti_dokumen_file'] = $request->file('bukti_dokumen_file')->store('pengembangan-kompetensi', 'public');
        }
        if ($request->pengembangan_id) {
            $old = (array) DB::table('pengembangan_kompetensi_pegawai')->where('id', $request->pengembangan_id)->first();
            $data['updated_at'] = now();
            DB::table('pengembangan_kompetensi_pegawai')->where('id', $request->pengembangan_id)->update($data);
            ActivityLog::record($request->pegawai_id ?? ($old['pegawai_id'] ?? null), 'Pengembangan Kompetensi', 'Ubah', $old, $data);
            return response()->json(['status' => 'success']);
        }
        $data['created_at'] = now();
        DB::table('pengembangan_kompetensi_pegawai')->insert($data);
        ActivityLog::record($request->pegawai_id ?? null, 'Pengembangan Kompetensi', 'Tambah', null, $data);
        return response()->json(['status' => 'success']);
    }

    public function destroy($id)
    {
        $row = DB::table('pengembangan_kompetensi_pegawai')->where('id', $id)->first();
        if ($row && $row->bukti_dokumen_file) Storage::disk('public')->delete($row->bukti_dokumen_file);
                ActivityLog::record($row->pegawai_id ?? null, 'Pengembangan Kompetensi', 'Hapus', (array)$row, null);
        DB::table('pengembangan_kompetensi_pegawai')->where('id', $id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Data berhasil dihapus']);
    }
}
