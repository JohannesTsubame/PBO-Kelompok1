<head>
    <link rel="stylesheet" href="{{asset('css/pesanan/edit.css')}}"/>
</head>

<body>

<div class="TopBar">
    <a href="{{route('barang.index')}}" style="padding-left: 25px">Barang</a>
    <a href="{{route('pesanan.index')}}">Pesanan</a>
    <a {{--href="{{route('pembelian.index')}}"   --}}>Pembelian</a>
    <a href="{{route('pembeli.index')}}">Pembeli</a>
    <a href="{{route('supplier.index')}}">Supplier</a>
</div>

<div class="EditDataForm">
<a href="{{ route('pesanan.index') }}"><i class="arrow left"></i></a>
<form action="{{route('pesanan.update', $pesanan->id)}}" method="POST">
    @csrf
    @method("PUT")
    <h2>ID Pesanan : </h2>
    <input type="text" name="id_pesanan" required value="{{old('id_pesanan', $pesanan->id_pesanan)}}">
    <br/>

    <h2>ID Pelanggan : </h2>
    <input type="text" name="id_pelanggan" required value="{{old('id_pelanggan', $pesanan->id_pelanggan)}}">
    <br/>

    <h2>ID Barang : </h2>
    <input type = "text" name="id_barang" required value="{{old('id_barang', $pesanan->id_barang)}}">
    <br/>

    <h2>Quantity :</h2>
    <input type="text" name="qty" required value="{{old('qty', $pesanan->qty)}}">
    <br/>

    <h2>Tanggal Pesanan :</h2>
    <input type="date" name="tgl_pesan" required value="{{old('tgl_pesan', $pesanan->tgl_pesan)}}">
    <br/>

    <button type="submit">Save Data</button>
</form>
</div>
</body>