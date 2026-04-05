<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Msupplier;

class Csupplier extends Controller
{
    public function index() {
        $supplier = Msupplier::all();
        return view("supplier.index", compact("supplier"));
    }

    public function add() {
        return view("supplier.add");
    }

    public function save(Request $request) {
        $supplier = new Msupplier();
        $supplier->id_supplier = $request->id_supplier;
        $supplier->nama = $request->nama;
        $supplier->alamat = $request->alamat;
        $supplier->kode_pos = $request->kode_pos;
        $supplier->kota = $request->kota;
        $supplier->save();

        return redirect()->route("supplier.index")->with("Sukses");
    }

    public function edit($id) {
        $supplier = Msupplier::FindOrFail($id);
        return view("supplier.edit", compact("supplier"));
    }

    public function update(Request $request, $id) {
        $supplier = Msupplier::FindOrFail($id);
        $supplier->id_supplier = $request->id_supplier;
        $supplier->nama = $request->nama;
        $supplier->alamat = $request->alamat;
        $supplier->kode_pos = $request->kode_pos;
        $supplier->kota = $request->kota;
        $supplier->save();

        return redirect()->route("supplier.index")->with("Sukses");
    }

    public function delete($id) {
        $supplier = Msupplier::FindOrFail($id);
        $supplier->delete();

        return redirect()->route("supplier.index")->with("Sukses");
    }
}
