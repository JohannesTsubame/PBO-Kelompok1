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
        $pesanan->id_pesanan = $request->id_pesanan;
        $pesanan->id_pelanggan = $request->id_pelanggan;
        $pesanan->id_barang = $request->id_pelanggan;
        $pesanan->qty = $request->qty;
        $pesanan->tgl_pesan = $request->tgl_pesan;
        $pesanan->save();

        return redirect()->route("pesanan.index")->with("Sukses");
    }

    public function edit($id) {
        $pesanan = Mpesanan::FindOrFail($id);
        
        return view("pesanan.edit", compact("pesanan"));
    }

    public function update(Request $request, $id) {
        $pesanan = Mpesanan::FindOrFail($id);
        $pesanan->id_pesanan = $request->id_pesanan;
        $pesanan->id_pelanggan = $request->id_pelanggan;
        $pesanan->id_barang = $request->id_pelanggan;
        $pesanan->qty = $request->qty;
        $pesanan->tgl_pesan = $request->tgl_pesan;
        $pesanan->save();

        return redirect()->route("pesanan.index")->with("Sukses");
    }

    public function delete($id) {
        $pesanan = Mpesanan::FindOrFail($id);
        $pesanan->delete();

        return redirect()->route("pesanan.index")->with("Sukses, Berhasil Terhapus");
    }
}
