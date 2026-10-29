<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FarmasiController extends Controller
{
    // Menampilkan halaman data obat
    public function indexObat()
    {
        $data = DB::table('obat')->get();
        return view('data-obat', ['data' => $data]);
    }

    // Menampilkan halaman kategori obat
    public function indexKategori()
    {
        $data = DB::table('kategori')->get();
        return view('kategori-obat', ['data' => $data]);
    }

    // Proses tambah obat
    public function storeObat(Request $request)
    {
        DB::table('obat')->insert([
            'kode_obat' => $request->kode_obat,
            'nama_obat' => $request->nama_obat,
            'kategori' => $request->kategori,
            'sediaan' => $request->sediaan,
            'pabrikan' => $request->pabrikan,
        ]);

        return redirect('/data-obat');
    }

    // Proses hapus obat
    public function destroyObat($id)
    {
        DB::table('obat')->where('id', $id)->delete();
        return redirect('/data-obat');
    }
}