<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PasanganController extends Controller
{
    public function indexData(Request $request)
    {
        $q = DB::table('pasangan_pegawai');
        if ($request->filled('pegawai_id')) $q->where('pegawai_id', $request->pegawai_id);
        else return response()->json([]);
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
            $data['updated_at'] = now();
            DB::table('pasangan_pegawai')->where('id', $request->pasangan_id)->update($data);
            return response()->json(['status' => 'success']);
        }

        $data['created_at'] = now();
        DB::table('pasangan_pegawai')->insert($data);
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
        DB::table('pasangan_pegawai')->where('id', $id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Pasangan berhasil dihapus']);
    }
}
