<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Support\ActivityLog;

class AlamatController extends Controller
{
    public function indexData(Request $request)
    {
        $q = DB::table('alamat_pegawai');
        $ids = $request->input('pegawai_ids', $request->input('pegawai_id'));
        if (is_string($ids)) $ids = array_filter(explode(',', $ids));
        if (is_array($ids)) $ids = array_values(array_filter($ids, fn($v)=>$v!==null && $v!==''));
        if (empty($ids)) return response()->json([]);
        $q->whereIn('pegawai_id', $ids);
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

            $old = (array) DB::table('alamat_pegawai')->where('id', $request->alamat_id)->first();
            $data = [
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
            ];
            DB::table('alamat_pegawai')->where('id', $request->alamat_id)->update($data);
            ActivityLog::record($request->pegawai_id ?? ($old['pegawai_id'] ?? null), 'Alamat', 'Ubah', $old, $data);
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

        $data = [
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
        ];
        DB::table('alamat_pegawai')->insert($data);
        ActivityLog::record($request->pegawai_id ?? null, 'Alamat', 'Tambah', null, $data);
        return response()->json(['status' => 'success']);
    }

    public function update(Request $request, $id)
    {
        $old = (array) DB::table('alamat_pegawai')->where('id', $id)->first();
        $data = [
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
        ];
        DB::table('alamat_pegawai')->where('id', $id)->update($data);
        ActivityLog::record($old['pegawai_id'] ?? null, 'Alamat', 'Ubah', $old, $data);
        return back()->with('success', 'Alamat diupdate');
    }

    public function destroy($id)
    {
        $row = DB::table('alamat_pegawai')->where('id', $id)->first();
                ActivityLog::record($row->pegawai_id ?? null, 'Alamat', 'Hapus', (array)$row, null);
        DB::table('alamat_pegawai')->where('id', $id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Alamat berhasil dihapus']);
    }
}
