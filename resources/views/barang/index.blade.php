<head>
    <link rel="stylesheet" href="{{asset('css/barang/index.css')}}"/>
</head>

<body>

<div class="TopBar">
    <a href="{{route('barang.index')}}" style="padding-left: 25px">Barang</a>
    <a href="{{route('pesanan.index')}}">Pesanan</a>
    <a href="{{route('pembelian.index')}}" >Pembelian</a>
    <a href="{{route('pembeli.index')}}">Pembeli</a>
    <a href="{{route('supplier.index')}}">Supplier</a>
</div>

<div class="Main">
<div class ="Header">
    <h1>TABLE BARANG :</h1>

    <form action="{{ route('barang.add') }}" class="AddData" >
        <input type="submit" value="Add Data" >
    </form>
</div>

<div class="sheet">
<table style="width: 100%">
    <thead>
        <tr>
            <th style="width:7%">ID Barang</th>
            <th>Nama Barang</th>
            <th>Varian</th>
            <th>Harga Beli</th>
            <th>Harga Jual</th>
            <th style="width:10%; text-align:center">Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($barang as $b)
            <tr>
                <td>{{$b->id_barang}}</td>
                <td>{{$b->nama}}</td>
                <td>{{$b->varian}}</td>
                <td>
                    <div class="beli">
                        <span>Rp</span>
                        <span>{{number_format($b->harga_beli,2,",",".")}}</span>
                    </div>
                </td>
                <td>
                    <div class="beli">
                        <span>Rp</span>
                        <span>{{number_format($b->harga_jual,2,",",".")}}</span>
                    </div>
                </td>
                <td class="action">
                    <form action="{{route('barang.edit', $b->id)}}">
                        <button type="submit" class="edit">Edit</button>
                    </form>
                    <form 
                    action="{{route('barang.delete', $b->id)}}"
                    method="POST" 
                    onsubmit="return confirm('Yakin ingin menghapus data ini? id item : {{$b->id_barang}}');">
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