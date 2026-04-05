<head>
    <link rel="stylesheet" href="{{asset('css/pembelian/edit.css')}}"/>
</head>

<body>

<div class="TopBar">
    <a href="{{route('barang.index')}}" style="padding-left: 25px">Barang</a>
    <a href="{{route('pesanan.index')}}">Pesanan</a>
    <a href="{{route('pembelian.index')}}">Pembelian</a>
    <a href="{{route('pembeli.index')}}">Pembeli</a>
    <a href="{{route('supplier.index')}}">Supplier</a>
</div>

<div class="EditDataForm">
<a href="{{ route('pembelian.index') }}"><i class="arrow left"></i></a>
<form action="{{route('pembelian.update', $pembelian->id)}}" method="POST">
    @csrf
    @method("PUT")
    <h2>ID Pembelian : </h2>
    <input type="text" name="id_pembelian" required value="{{old('id_pembelian', $pembelian->id_pembelian)}}">
    <br/>

    <h2>ID Barang : </h2>
    <input type="text" name="id_barang" required value="{{old('id_barang', $pembelian->id_barang)}}">
    <br/>

    <h2>ID Supplier : </h2>
    <input type = "text" name="id_supplier" required value="{{old('id_supplier', $pembelian->id_supplier)}}">
    <br/>

    <h2>Quantity :</h2>
    <input type="text" name="qty" required value="{{old('qty', $pembelian->qty)}}">
    <br/>

    <h2>Tanggal Pembelian :</h2>
    <input type="date" name="tgl" required value="{{old('tgl', $pembelian->tgl)}}">
    <br/>

    <button type="submit">Save Data</button>
</form>
</div>
</body>