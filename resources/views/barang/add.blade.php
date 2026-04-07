<head>
    <link rel="stylesheet" href="{{asset('css/barang/add.css')}}"/>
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
<a href="{{ route('barang.index') }}"><i class="arrow left"></i></a>
<form action="{{route('barang.save')}}" method="POST">
    @csrf
    <h2>ID Barang : </h2>
    <input type="text" name="id_barang" style="width: 100%" required>
    @error('id_barang')
        ID Barang Maksimal 6 Karakter dan Tidak Sama Dengan ID Lain
    @enderror
    <br/>

    <h2>Nama : </h2>
    <input type="text" name="nama" style="width: 100%" required>
    @error('nama')
        Nama Minimal 3 Karakter dan Hanya Huruf Alfabet
    @enderror
    <br/>

    <h2>Varian : </h2>
    <input type = "text" name="varian" style="width: 100%" required>
    @error('varian')
        {{$message}}        
    @enderror
    <br/>

    <h2>Harga Beli (Rp) :</h2>
    <input type="number" name="harga_beli" required>
    @error('harga_beli')
        Harga Minimal Rp 1.000,00        
    @enderror
    <br/>

    <h2>Harga Jual (Rp) :</h2>
    <input type="number" name="harga_jual" required>
    @error('harga_jual')
        Harga Minimal Rp 1.000,00          
    @enderror
    <br/>

    <button type="submit">Save Data</button>
</form>
</div>
</body>