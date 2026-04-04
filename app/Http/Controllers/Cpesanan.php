<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mpesanan;

class Cpesanan extends Controller
{
    public function index() {
        $pesanan = Mpesanan::all();
        return view("pesanan.index", compact("pesanan"));
    }

    public function add() {
        return view("pesanan.add");
    }

    public function save(Request $request) {
        $pesanan = new Mpesanan();
        $pesanan->id_barang = $request->id_barang;
        $pesanan->nama = $request->nama;
        $pesanan->varian = $request->varian;
        $pesanan->harga_beli = $request->harga_beli;
        $pesanan->harga_jual = $request->harga_jual;

        return redirect()->route("pesanan.index")->with("Sukses");
    }
}
