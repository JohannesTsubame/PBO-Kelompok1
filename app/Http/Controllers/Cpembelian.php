<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mpembelian;

class Cpembelian extends Controller
{
    public function index() {
        $pembelian = Mpembelian::all();
        return view("pembelian.index", compact("pembelian"));
    }

    public function add() {
        return view("pembelian.add");
    }

    public function save(Request $request) {
        $pembelian = new Mpembelian();

        $pembelian->id_pembelian = $request->id_pembelian;
        $pembelian->id_barang = $request->id_barang;
        $pembelian->id_supplier = $request->id_supplier;
        $pembelian->qty = $request->qty;
        $pembelian->tgl = $request->tgl;

        $pembelian->save();

        return redirect()->route("pembelian.index")->with("Sukses");
    }

    public function edit($id) {
        $pembelian =  Mpembelian::FindOrFail($id);

        return view("pembelian.edit", compact("pembelian"));
    }

    public function update(Request $request, $id) {
        $pembelian = Mpembelian::FindOrFail($id);

        $pembelian->id_pembelian = $request->id_pembelian;
        $pembelian->id_barang = $request->id_barang;
        $pembelian->id_supplier = $request->id_supplier;
        $pembelian->qty = $request->qty;
        $pembelian->tgl = $request->tgl;

        $pembelian->save();

        return redirect()->route("pembelian.index")->with("Sukses");
    }

    public function delete($id) {
        $pembelian = Mpembelian::FindOrFail($id);
        $pembelian->delete();

        return redirect()->route("pembelian.index")->with("Sukses");
    }
}
