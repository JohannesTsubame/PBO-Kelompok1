<head>
    <link rel="stylesheet" href="{{asset('css/pembeli/add.css')}}"/>
</head>

<div class="TopBar">
    <a href="{{route('barang.index')}}" style="padding-left: 25px">Barang</a>
    <a href="{{route('pesanan.index')}}">Pesanan</a>
    <a href="{{route('pembelian.index')}}"  >Pembelian</a>
    <a href="{{route('pembeli.index')}}">Pembeli</a>
    <a href="{{route('supplier.index')}}">Supplier</a>
</div>

<body>
<div class="InputDataForm">
<a href="{{ route('pembeli.index') }}"><i class="arrow left"></i></a>
<form class="form-grid" action="{{route('pembeli.save')}}" method="POST">
    @csrf

    <div class="form-group">
        <h2>ID Pembeli :</h2>
        <input type="text" name="id_pembeli" required>
        <div class="error" style="margin-top: 10px">
            @error("id_pembeli")
                {{$message}}
            @enderror
        </div>
    </div>

    <div class="form-group">
        <h2>Nama :</h2>
        <input type="text" name="nama" required>
        <div class="error" style="margin-top: 10px">
            @error("nama")
                {{$message}}
            @enderror
        </div>
    </div>

    <div class="form-group">
        <h2>Kelamin :</h2>
        <select name="jns_kelamin" required>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select>
    </div>

    <div class="form-group">
        <h2>Kode Pos :</h2>
        <input type="text" name="kode_pos" required>
    </div>

    <div class="form-group">
        <h2>Kota :</h2>
        <input type="text" name="kota" required>
    </div>

    <div class="form-group">
        <h2>Tanggal Lahir :</h2>
        <input type="date" name="tgl_lahir" required>
    </div>

    <div class="form-group full">
        <h2>Alamat :</h2>
        <textarea name="alamat" required></textarea>
    </div>

    <button type="submit">Save Data</button>
</form>
</div>
</body>