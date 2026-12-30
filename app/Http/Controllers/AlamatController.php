<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AlamatController extends Controller
{
    public function indexData(Request $request)
    {
        $q = DB::table('alamat_pegawai');
        if ($request->filled('pegawai_id')) $q->where('pegawai_id', $request->pegawai_id);
        else return response()->json([]);
        return response()->json($q->get());
    }

    public function store(Request $request)
    {
        // Jika ada alamat_id, lakukan UPDATE; jika tidak, lakukan INSERT
        if ($request->alamat_id) {
            // Home base validation saat edit: izinkan jika record yang diedit sendiri
            if ($request->is_homebase && $request->alamat_id) {
                $existing = DB::table('alamat_pegawai')
                    ->where('pegawai_id', $request->pegawai_id)
                    ->where('is_homebase', true)
                    ->where('id', '!=', $request->alamat_id)
                    ->exists();

                if ($existing) {
                    return response()->json([
                        'status' => 'error', 
                        'message' => 'Home base sudah ada. Harap ubah status alamat yang ada sebelum menambah home base baru.'
                    ], 422);
                }
            }

            DB::table('alamat_pegawai')->where('id', $request->alamat_id)->update([
                'pegawai_id' => $request->pegawai_id,
                'alamat' => $request->alamat,
                'provinsi' => $request->provinsi,
                'kabupaten' => $request->kabupaten,
                'kecamatan' => $request->kecamatan,
                'kota' => $request->kabupaten,
                'jenis_alamat' => $request->jenis_alamat,
                'is_homebase' => $request->is_homebase ?? false,
                'rt' => $request->rt,
                'rw' => $request->rw,
                'nomor_telepon' => $request->nomor_telepon,
                'kelurahan' => $request->kelurahan,
                'kode_pos' => $request->kode_pos,
                'updated_at' => now(),
            ]);
            return response()->json(['status' => 'success']);
        }

        // CREATE: validasi home base
        if ($request->is_homebase) {
            $existing = DB::table('alamat_pegawai')
                ->where('pegawai_id', $request->pegawai_id)
                ->where('is_homebase', true)
                ->exists();

            if ($existing) {
                return response()->json([
                    'status' => 'error', 
                    'message' => 'Home base sudah ada. Harap ubah status alamat yang ada sebelum menambah home base baru.'
                ], 422);
            }
        }

        DB::table('alamat_pegawai')->insert([
            'pegawai_id' => $request->pegawai_id,
            'alamat' => $request->alamat,
            'provinsi' => $request->provinsi,
            'kabupaten' => $request->kabupaten,
            'kecamatan' => $request->kecamatan,
            'kota' => $request->kabupaten,
            'jenis_alamat' => $request->jenis_alamat,
            'is_homebase' => $request->is_homebase ?? false,
            'rt' => $request->rt,
            'rw' => $request->rw,
            'nomor_telepon' => $request->nomor_telepon,
            'kelurahan' => $request->kelurahan,
            'kode_pos' => $request->kode_pos,
            'created_at' => now(),
        ]);
        return response()->json(['status' => 'success']);
    }

    public function update(Request $request, $id)
    {
        DB::table('alamat_pegawai')->where('id', $id)->update([
            'alamat' => $request->alamat,
            'provinsi' => $request->provinsi,
            'kabupaten' => $request->kabupaten,
            'kecamatan' => $request->kecamatan,
            'rt' => $request->rt,
            'rw' => $request->rw,
            'nomor_telepon' => $request->nomor_telepon,
            'kelurahan' => $request->kelurahan,
            'kode_pos' => $request->kode_pos,
            'updated_at' => now(),
        ]);
        return back()->with('success', 'Alamat diupdate');
    }

    public function destroy($id)
    {
        DB::table('alamat_pegawai')->where('id', $id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Alamat berhasil dihapus']);
    }
}
