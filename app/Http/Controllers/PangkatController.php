<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Support\ActivityLog;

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
        foreach (['sk_pangkat_file','dok_persetujuan_teknis_file'] as $f) {
            if ($request->hasFile($f)) $data[$f] = $request->file($f)->store('pangkat', 'public');
        }
        if ($request->pangkat_id) {
            $old = (array) DB::table('pangkat_pegawai')->where('id', $request->pangkat_id)->first();
            $data['updated_at'] = now();
            DB::table('pangkat_pegawai')->where('id', $request->pangkat_id)->update($data);
            ActivityLog::record($request->pegawai_id ?? ($old['pegawai_id'] ?? null), 'Pangkat', 'Ubah', $old, $data);
            return response()->json(['status' => 'success']);
        }
        $data['created_at'] = now();
        DB::table('pangkat_pegawai')->insert($data);
        ActivityLog::record($request->pegawai_id ?? null, 'Pangkat', 'Tambah', null, $data);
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
                ActivityLog::record($row->pegawai_id ?? null, 'Pangkat', 'Hapus', (array)$row, null);
        DB::table('pangkat_pegawai')->where('id', $id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Data pangkat berhasil dihapus']);
    }
}
