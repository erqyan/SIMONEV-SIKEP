<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
        DB::table('pegawai')->insert([
            'nip' => $request->nip,
            'nama' => $request->nama,
            'satuan_kerja_id' => 1,
            'status_pns' => $request->status_pns,
            'created_at' => now(),
        ]);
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
            DB::table('pegawai')->where('id', $request->pegawai_id)->update($data);
            return response()->json(['status' => 'success', 'id' => (int)$request->pegawai_id]);
        }
        $data['created_at'] = now();
        $id = DB::table('pegawai')->insertGetId($data);
        return response()->json(['status' => 'success', 'id' => $id]);
    }

    public function update(Request $request, $id)
    {
        DB::table('pegawai')->where('id', $id)->update([
            'nama' => $request->nama,
            'updated_at' => now(),
        ]);
        return redirect()->route('pegawai.index')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        DB::table('pegawai')->where('id', $id)->delete();
        return redirect()->route('pegawai.index')->with('success', 'Data berhasil dihapus');
    }

    public function destroyData($id)
    {
        DB::table('pegawai')->where('id', $id)->delete();
        return response()->json(['status' => 'success']);
    }
}
