<head>
    <link rel="stylesheet" href="{{asset('css/supplier/edit.css')}}"/>
</head>

<body>

<div class="TopBar">
    <a href="{{route('barang.index')}}" style="padding-left: 25px">Barang</a>
    <a {{--href="{{route('pesanan.index')}}"--}}>Pesanan</a>
    <a {{--href="{{route('pembelian.index')}}"   --}}>Pembelian</a>
    <a href="{{route('pembeli.index')}}">Pembeli</a>
    <a href="{{route('supplier.index')}}">Supplier</a>
</div>

<div class="EditDataForm">
<a href="{{ route('supplier.index') }}"><i class="arrow left"></i></a>
<form action="{{route('supplier.update', $supplier->id)}}" method="POST">
    @csrf
    @method("PUT")
    <h2>ID Supplier : </h2>
    <input type="text" name="id_supplier" required readonly value="{{old('id_supplier', $supplier->id_supplier)}}">
    <br/>

    <h2>Nama : </h2>
    <input type="text" name="nama" required value="{{old('nama', $supplier->nama)}}">
    <br/>

    <h2>Alamat : </h2>
    <input type = "text" name="alamat" required value="{{old('alamat', $supplier->alamat)}}">
    <br/>

    <h2>Kode Pos :</h2>
    <input type="text" name="kode_pos" required value="{{old('kode_pos', $supplier->kode_pos)}}">
    <br/>

    <h2>Kota :</h2>
    <input type="text" name="kota" required value="{{old('kota', $supplier->kota)}}">
    <br/>

    <button type="submit">Save Data</button>
</form>
</div>
</body>