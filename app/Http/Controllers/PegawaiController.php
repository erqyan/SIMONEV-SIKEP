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
}
