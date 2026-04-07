<head>
    <link rel="stylesheet" href="{{asset('css/supplier/index.css')}}"/>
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
    <h1>TABLE SUPPLIER :</h1>

    <form action="{{ route('supplier.add') }}" class="AddData" >
        <input type="submit" value="Add Data" >
    </form>
</div>

<div class="sheet">
<table style="width: 100%">
    <thead>
        <tr>
            <th style="width:7%">ID Supplier</th>
            <th>Nama Supplier</th>
            <th>Alamat</th>
            <th>Kode Pos</th>
            <th>Kota</th>
            <th style="width:10%; text-align:center">Action</th>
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
                <td class="action">
                    <form action="{{route('supplier.edit', $s->id)}}">
                        <button type="submit" class="edit">Edit</button>
                    </form>
                    <form 
                    action="{{route('supplier.delete', $s->id)}}"
                    method="POST" 
                    onsubmit="return confirm('Yakin ingin menghapus data ini? id item : {{$s->id_supplier}}');">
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