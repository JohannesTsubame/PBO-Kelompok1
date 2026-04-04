<form action="{{route('supplier.save')}}" method="POST">
    @csrf
    ID supplier : 
    <input type="text" name="id_supplier" required>
    <br/>

    Nama : 
    <input type="text" name="nama" required>
    <br/>

    Alamat : 
    <input type = "text" name="alamat" required>
    <br/>

    Kode Pos :
    <input type="text" name="kode_pos" required>
    <br/>

    Kota :
    <input type="text" name="kota" required>
    <br/>

    <button type="submit">Save Data</button>
    <a href="{{ route('supplier.index') }}">Kembali</a>
</form>