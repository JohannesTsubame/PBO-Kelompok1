<head>
    <link rel="stylesheet" href="{{asset('css/barang/edit.css')}}"/>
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
<a href="{{ route('barang.index') }}"><i class="arrow left"></i></a>
<form action="{{route('barang.update', $barang->id)}}" method="POST">
    @csrf
    @method("PUT")
    <h2>ID Barang : </h2>
    <input type="text" name="id_barang" required value="{{old('id_barang', $barang->id_barang)}}">
    <div class="error" style="margin-top: 10px">
    @error('id_barang')
        ID Barang Maksimal 6 Karakter dan Tidak Sama Dengan ID Lain      
    @enderror
    </div>

    <h2>Nama : </h2>
    <input type="text" name="nama" required value="{{old('nama', $barang->nama)}}">
    <div class="error" style="margin-top: 10px">
    @error('nama')
        Nama Minimal 3 Karakter dan Hanya Huruf Alfabet
    @enderror
    </div>
    

    <h2>Varian : </h2>
    <input type = "text" name="varian" required value="{{old('varian', $barang->varian)}}">
    @error('varian')
        {{$message}}        
    @enderror

    <h2>Harga Beli (Rp) :</h2>
    <input type="number" name="harga_beli" required value="{{old('harga_beli', $barang->harga_beli)}}">
    <div class="error" style="margin-top: 10px">
    @error('harga_beli')
        Harga Minimal Rp 1.000,00        
    @enderror
    </div>
    
    <h2>Harga Jual (Rp) :</h2>
    <input type="number" name="harga_jual" required value="{{old('harga_jual', $barang->harga_jual)}}">
    <div class="error" style="margin-top: 10px">
    @error('harga_jual')
        Harga Minimal Rp 1.000,00        
    @enderror
    </div>
    
    <button type="submit">Save Data</button>
</form>
</div>
</body>