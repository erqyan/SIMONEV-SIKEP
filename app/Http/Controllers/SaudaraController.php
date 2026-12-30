<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Support\ActivityLog;

class SaudaraController extends Controller
{
    public function indexData(Request $request)
    {
        $q = DB::table('saudara_pegawai');
        $ids = $request->input('pegawai_ids', $request->input('pegawai_id'));
        if (is_string($ids)) $ids = array_filter(explode(',', $ids));
        if (is_array($ids)) $ids = array_values(array_filter($ids, fn($v)=>$v!==null && $v!==''));
        if (empty($ids)) return response()->json([]);
        $q->whereIn('pegawai_id', $ids);
        return response()->json($q->orderBy('id')->get());
    }

    public function store(Request $request)
    {
        $data = [
            'pegawai_id' => $request->pegawai_id,
            'hubungan_keluarga' => $request->hubungan_keluarga,
            'pekerjaan' => $request->pekerjaan,
            'nama' => $request->nama,
            'masih_hidup' => $request->masih_hidup,
            'status_perkawinan' => $request->status_perkawinan,
            'tanggal_menikah' => $request->tanggal_menikah,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'agama' => $request->agama,
            'no_hp' => $request->no_hp,
            'nik' => $request->nik,
        ];
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('saudara', 'public');
        }
        if ($request->saudara_id) {
            $old = (array) DB::table('saudara_pegawai')->where('id', $request->saudara_id)->first();
            $data['updated_at'] = now();
            DB::table('saudara_pegawai')->where('id', $request->saudara_id)->update($data);
            ActivityLog::record($request->pegawai_id ?? ($old['pegawai_id'] ?? null), 'Saudara', 'Ubah', $old, $data);
            return response()->json(['status' => 'success']);
        }
        $data['created_at'] = now();
        DB::table('saudara_pegawai')->insert($data);
        ActivityLog::record($request->pegawai_id ?? null, 'Saudara', 'Tambah', null, $data);
        return response()->json(['status' => 'success']);
    }

    public function destroy($id)
    {
        $row = DB::table('saudara_pegawai')->where('id', $id)->first();
        if ($row && $row->foto) Storage::disk('public')->delete($row->foto);
                ActivityLog::record($row->pegawai_id ?? null, 'Saudara', 'Hapus', (array)$row, null);
        DB::table('saudara_pegawai')->where('id', $id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Data saudara berhasil dihapus']);
    }
}
