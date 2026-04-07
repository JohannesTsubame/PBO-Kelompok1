<head>
    <link rel="stylesheet" href="{{asset('css/pembeli/edit.css')}}"/>
</head>

<div class="TopBar">
    <a href="{{route('barang.index')}}" style="padding-left: 25px">Barang</a>
    <a href="{{route('pesanan.index')}}">Pesanan</a>
    <a href="{{route('pembelian.index')}}"  >Pembelian</a>
    <a href="{{route('pembeli.index')}}">Pembeli</a>
    <a href="{{route('supplier.index')}}">Supplier</a>
</div>

<body>
<div class="EditDataForm">
<a href="{{ route('pembeli.index', $pembeli->id) }}"><i class="arrow left"></i></a>
<form class="form-grid" action="{{route('pembeli.update', $pembeli->id)}}" method="POST">
    @csrf
    @method("PUT")
    <div class="form-group">
        <h2>ID Pembeli :</h2>
        <input type="text" name="id_pembeli" required readonly value='{{old("id_pembeli", $pembeli->id_pembeli)}}'>
        <div class="error" style="margin-top: 10px">
            @error("id_pembeli")
                {{$message}}
            @enderror   
        </div>
    </div>

    <div class="form-group">
        <h2>Nama :</h2>
        <input type="text" name="nama" required value='{{old("nama", $pembeli->nama)}}'>
        <div class="error" style="margin-top: 10px">
            @error("nama")
                {{$message}}
            @enderror
        </div>
    </div>

    <div class="form-group">
        <h2>Kelamin :</h2>
        <select name="jns_kelamin" required>
            <option>
                Male
            </option>
            <option value="Female">
                Female
            </option>
        </select>
    </div>

    <div class="form-group">
        <h2>Kode Pos :</h2>
        <input type="text" name="kode_pos" required value='{{old("kode_pos", $pembeli->kode_pos)}}'>
    </div>

    <div class="form-group">
        <h2>Kota :</h2>
        <input type="text" name="kota" required value='{{old("kota", $pembeli->kota)}}'>
    </div>

    <div class="form-group">
        <h2>Tanggal Lahir :</h2>
        <input type="date" name="tgl_lahir" required value='{{old("tgl_lahir", $pembeli->tgl_lahir)}}'>
    </div>

    <div class="form-group full">
        <h2>Alamat :</h2>
        <textarea name="alamat" required>{{old("alamat", $pembeli->alamat)}} </textarea>
    </div>

    <button type="submit">Save Data</button>
</form>
</div>
</body>