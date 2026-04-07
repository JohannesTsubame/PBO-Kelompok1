<head>
    <link rel="stylesheet" href="{{asset('css/pembeli/index.css')}}"/>
</head>

<body>

<div class="TopBar">
    <a href="{{route('barang.index')}}" style="padding-left: 25px">Barang</a>
    <a href="{{route('pesanan.index')}}">Pesanan</a>
    <a href="{{route('pembelian.index')}}"  >Pembelian</a>
    <a href="{{route('pembeli.index')}}">Pembeli</a>
    <a href="{{route('supplier.index')}}">Supplier</a>
</div>

<div class="Main">
<div class ="Header">
    <h1>TABLE PEMBELI :</h1>

    <form action="{{ route('pembeli.add') }}" class="AddData" >
        <input type="submit" value="Add Data" >
    </form>
</div>

<div class="sheet">
<table style="width: 100%">
    <thead>
        <tr>
            <th style="width:7%">ID Pembeli</th>
            <th style="width: 20%">Nama Pembeli</th>
            <th>Kelamin</th>
            <th>Alamat</th>
            <th>Kode Pos</th>
            <th>Kota</th>
            <th style="width: 7%">Tanggal Lahir</th>
            <th style="width:10%; text-align:center">Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($pembeli as $p)
            <tr>
                <td>{{$p->id_pembeli}}</td>
                <td>{{$p->nama}}</td>
                <td>{{$p->jns_kelamin}}</td>
                <td>{{$p->alamat}}</td>
                <td>{{$p->kode_pos}}</td>
                <td>{{$p->kota}}</td>
                <td>{{$p->tgl_lahir}}</td>
                <td class="action">
                    <form action="{{route('pembeli.edit', $p->id)}}">
                        <button type="submit" class="edit">Edit</button>
                    </form>
                    <form 
                    action="{{route('pembeli.delete', $p->id)}}"
                    method="POST" 
                    onsubmit="return confirm('Yakin ingin menghapus data ini? id item : {{$p->id_pembeli}}');">
                        @csrf
                        @method("DELETE")
                        <button type="submit" class="delete">
                            Delete 
                        </button>
                    </form>
                </td>

            </tr>
        @endforeach

    </tbody>
</table>
</div>
</body>
</div>