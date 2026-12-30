<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class KartuController extends Controller
{
    public function indexData(Request $request)
    {
        $q = DB::table('kartu_pegawai');
        if ($request->filled('pegawai_id')) $q->where('pegawai_id', $request->pegawai_id);
        else return response()->json([]);
        return response()->json($q->orderBy('id')->get());
    }

    public function store(Request $request)
    {
        $data = [
            'pegawai_id' => $request->pegawai_id,
            'jenis_kartu' => $request->jenis_kartu,
            'no_kartu' => $request->no_kartu,
            'keterangan' => $request->keterangan,
        ];

        if ($request->hasFile('file_kartu')) {
            $path = $request->file('file_kartu')->store('kartu', 'public');
            $data['file_kartu'] = $path;
        }

        if ($request->kartu_id) {
            if (!$request->hasFile('file_kartu')) {
                // keep existing file
            }
            $data['updated_at'] = now();
            DB::table('kartu_pegawai')->where('id', $request->kartu_id)->update($data);
            return response()->json(['status' => 'success']);
        }

        $data['created_at'] = now();
        DB::table('kartu_pegawai')->insert($data);
        return response()->json(['status' => 'success']);
    }

    public function destroy($id)
    {
        $row = DB::table('kartu_pegawai')->where('id', $id)->first();
        if ($row && $row->file_kartu) {
            Storage::disk('public')->delete($row->file_kartu);
        }
        DB::table('kartu_pegawai')->where('id', $id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Kartu berhasil dihapus']);
    }
}
