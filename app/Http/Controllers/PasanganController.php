<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Support\ActivityLog;

class PasanganController extends Controller
{
    public function indexData(Request $request)
    {
        $q = DB::table('pasangan_pegawai');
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
            'tanggal_menikah' => $request->tanggal_menikah,
            'pekerjaan' => $request->pekerjaan,
            'jabatan' => $request->jabatan,
            'instansi' => $request->instansi,
            'alamat_kantor' => $request->alamat_kantor,
            'nama' => $request->nama,
            'nomor_kartu_suami' => $request->nomor_kartu_suami,
            'pasangan_ke' => $request->pasangan_ke,
            'status_perkawinan' => $request->status_perkawinan,
            'masih_hidup' => $request->masih_hidup,
            'berhak_tunjangan' => $request->berhak_tunjangan,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'no_hp' => $request->no_hp,
            'nik' => $request->nik,
            'agama' => $request->agama,
            'pendidikan_terakhir' => $request->pendidikan_terakhir,
        ];

        foreach (['buku_nikah','ktp_pasangan','foto_pasangan'] as $f) {
            if ($request->hasFile($f)) {
                $data[$f] = $request->file($f)->store('pasangan', 'public');
            }
        }

        if ($request->pasangan_id) {
            $old = (array) DB::table('pasangan_pegawai')->where('id', $request->pasangan_id)->first();
            $data['updated_at'] = now();
            DB::table('pasangan_pegawai')->where('id', $request->pasangan_id)->update($data);
            ActivityLog::record($request->pegawai_id ?? ($old['pegawai_id'] ?? null), 'Pasangan', 'Ubah', $old, $data);
            return response()->json(['status' => 'success']);
        }

        $data['created_at'] = now();
        DB::table('pasangan_pegawai')->insert($data);
        ActivityLog::record($request->pegawai_id ?? null, 'Pasangan', 'Tambah', null, $data);
        return response()->json(['status' => 'success']);
    }

    public function destroy($id)
    {
        $row = DB::table('pasangan_pegawai')->where('id', $id)->first();
        if ($row) {
            foreach (['buku_nikah','ktp_pasangan','foto_pasangan'] as $f) {
                if ($row->$f) Storage::disk('public')->delete($row->$f);
            }
        }
                ActivityLog::record($row->pegawai_id ?? null, 'Pasangan', 'Hapus', (array)$row, null);
        DB::table('pasangan_pegawai')->where('id', $id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Pasangan berhasil dihapus']);
    }
}
