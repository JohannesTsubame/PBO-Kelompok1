<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Cdashboard;
use App\Http\Controllers\Cbarang;
use App\Http\Controllers\Cpembeli;
use App\Http\Controllers\Csupplier;

Route::get('/', function () {
    return view('welcome');
});

Route::get("/barang", [Cbarang::class, "index"])->name("barang.index");
Route::get("/barang/add", [Cbarang::class, "add"])->name("barang.add");
Route::post("/barang/save", [Cbarang::class, "save"])->name("barang.save");
Route::get("/barang/{id}/edit", [Cbarang::class, "edit"])->name("barang.edit");
Route::put("/barang/{id}/update", [Cbarang::class, "update"])->name("barang.update");
Route::delete("/barang/{id}/delete", [Cbarang::class, "delete"])->name("barang.delete");

Route::get("/pembeli", [Cpembeli::class, "index"])->name("pembeli.index");
Route::get("/pembeli/add", [Cpembeli::class, "add"])->name("pembeli.add");
Route::post("/pembeli/save", [Cpembeli::class, "save"])->name("pembeli.save");
Route::get("/pembeli/{id}/edit", [Cpembeli::class, "edit"])->name("pembeli.edit");
Route::put("/pembeli/{id}/update", [Cpembeli::class, "update"])->name("pembeli.update");
Route::delete("/pembeli/{id}/delete", [Cpembeli::class, "delete"])->name("pembeli.delete");

Route::get("/supplier", [Csupplier::class, "index"])->name("supplier.index");
Route::get("/supplier/add", [Csupplier::class, "add"])->name("supplier.add");
Route::post("/supplier/save", [Csupplier::class, "save"])->name("supplier.save");
Route::get("/supplier/{id}/edit", [Csupplier::class, "edit"])->name("supplier.edit");
Route::put("/supplier/{id}/update", [Csupplier::class, "update"])->name("supplier.update");
Route::delete("/supplier/{id}/delete", [Csupplier::class, "delete"])->name("supplier.delete");