<a href="{{ route('supplier.add') }}">Tambah Data</a>
<table style="width: 100%">
    <thead>
        <tr>
            <td>ID Supploier</td>
            <td>Nama</td>
            <td>Alamat</td>
            <td>Kode Pos</td>
            <td>Kota</td>
        </tr>
    </thead>
    <tbody>
        @foreach ($supplier as $s)
            <tr>
                <td>{{$s->id_supplier}}</td>
                <td>{{$s->nama}}</td>
                <td>{{$s->alamat}}</td>
                <td>{{$s->kode_pos}}</td>
                <td>{{$s->kota}}</td>
            </tr>
        @endforeach

    </tbody>
</table>