<head>
    <link rel="stylesheet" href="{{asset('css/pembelian/add.css')}}"/>
</head>

<div class="TopBar">
    <a href="{{route('barang.index')}}" style="padding-left: 25px">Barang</a>
    <a href="{{route('pesanan.index')}}">Pesanan</a>
    <a href="{{route('pembelian.index')}}">Pembelian</a>
    <a href="{{route('pembeli.index')}}">Pembeli</a>
    <a href="{{route('supplier.index')}}">Supplier</a>
</div>

<body>
<div class="InputDataForm">
<a href="{{ route('pembelian.index') }}"><i class="arrow left"></i></a>
<form action="{{route('pembelian.save')}}" method="POST">
    @csrf
    <h2>ID Pembelian : </h2>
    <input type="text" name="id_pembelian" required>
    <br/>

    <h2>ID Barang : </h2>
    <input type="text" name="id_barang" required>
    <br/>

    <h2>ID Supplier : </h2>
    <input type = "text" name="id_supplier" required>
    <br/>
 
    <h2>Quantity :</h2>
    <input type="number" name="qty" required>
    <br/>

    <h2>Tanggal Pembelian :</h2>
    <input type="date" name="tgl" required>
    <br/>

    <button type="submit">Save Data</button>
</form>
</div>
</body>