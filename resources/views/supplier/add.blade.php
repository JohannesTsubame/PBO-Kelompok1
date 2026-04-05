<head>
    <link rel="stylesheet" href="{{asset('css/supplier/add.css')}}"/>
</head>

<div class="TopBar">
    <a href="{{route('barang.index')}}" style="padding-left: 25px">Barang</a>
    <a {{--href="{{route('pesanan.index')}}"--}}>Pesanan</a>
    <a {{--href="{{route('pembelian.index')}}"   --}}>Pembelian</a>
    <a href="{{route('pembeli.index')}}">Pembeli</a>
    <a href="{{route('supplier.index')}}">Supplier</a>
</div>

<body>
<div class="InputDataForm">
<a href="{{ route('supplier.index') }}"><i class="arrow left"></i></a>
<form action="{{route('supplier.save')}}" method="POST">
    @csrf
    <h2>ID supplier : </h2>
    <input type="text" name="id_supplier" required>
    <br/>

    <h2>Nama : </h2>
    <input type="text" name="nama" required>
    <br/>

    <h2>Alamat : </h2>
    <input type = "text" name="alamat" required>
    <br/>
 
    <h2>Kode Pos :</h2>
    <input type="text" name="kode_pos" required>
    <br/>

    <h2>Kota :</h2>
    <input type="text" name="kota" required>
    <br/>

    <button type="submit">Save Data</button>
</form>
</div>
</body>