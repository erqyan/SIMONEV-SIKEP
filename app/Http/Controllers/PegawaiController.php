<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Support\ActivityLog;

class PegawaiController extends Controller
{
    public function index()
    {
        $pegawai = DB::table('pegawai')->get();
        return view('pegawai.index', compact('pegawai'));
    }

    public function indexData()
    {
        return response()->json(DB::table('pegawai')->orderBy('id')->get());
    }

    public function store(Request $request)
    {
        $data = [
            'nip' => $request->nip,
            'nama' => $request->nama,
            'satuan_kerja_id' => 1,
            'status_pns' => $request->status_pns,
            'created_at' => now(),
        ];
        $id = DB::table('pegawai')->insertGetId($data);
        ActivityLog::record($id, 'Biodata User', 'Tambah', null, $data);
        return redirect()->route('pegawai.index')->with('success', 'Data berhasil ditambah');
    }

    public function storeData(Request $request)
    {
        $data = [
            'nip' => $request->input('nip'),
            'nama' => $request->input('nama'),
            'gelar_depan' => $request->input('gelar_depan'),
            'gelar_belakang' => $request->input('gelar_belakang'),
            'satuan_kerja_id' => $request->input('satuan_kerja_id', 1),
            'status_pns' => $request->input('status_pns', 'PNS'),
            'email' => $request->input('email'),
            'no_telp' => $request->input('no_telp'),
            'tempat_lahir' => $request->input('tempat_lahir'),
            'tanggal_lahir' => $request->input('tanggal_lahir'),
            'updated_at' => now(),
        ];
        if ($request->pegawai_id) {
            $old = (array) DB::table('pegawai')->where('id', $request->pegawai_id)->first();
            DB::table('pegawai')->where('id', $request->pegawai_id)->update($data);
            ActivityLog::record($request->pegawai_id, 'Biodata User', 'Ubah', $old, $data);
            return response()->json(['status' => 'success', 'id' => (int)$request->pegawai_id]);
        }
        $data['created_at'] = now();
        $id = DB::table('pegawai')->insertGetId($data);
        ActivityLog::record($id, 'Biodata User', 'Tambah', null, $data);
        return response()->json(['status' => 'success', 'id' => $id]);
    }

    public function update(Request $request, $id)
    {
        $old = (array) DB::table('pegawai')->where('id', $id)->first();
        $data = [
            'nama' => $request->nama,
            'updated_at' => now(),
        ];
        DB::table('pegawai')->where('id', $id)->update($data);
        ActivityLog::record($id, 'Biodata User', 'Ubah', $old, $data);
        return redirect()->route('pegawai.index')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $row = DB::table('pegawai')->where('id', $id)->first();
        ActivityLog::record($id, 'Biodata User', 'Hapus', (array)$row, null);
        DB::table('pegawai')->where('id', $id)->delete();
        return redirect()->route('pegawai.index')->with('success', 'Data berhasil dihapus');
    }

    public function destroyData($id)
    {
        $row = DB::table('pegawai')->where('id', $id)->first();
        ActivityLog::record($id, 'Biodata User', 'Hapus', (array)$row, null);
        DB::table('pegawai')->where('id', $id)->delete();
        return response()->json(['status' => 'success']);
    }
}
