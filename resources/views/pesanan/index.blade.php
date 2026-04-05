<head>
    <link rel="stylesheet" href="{{asset('css/pesanan/index.css')}}"/>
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
    <h1>TABLE PESANAN :</h1>

    <form action="{{ route('pesanan.add') }}" class="AddData" >
        <input type="submit" value="Add Data" >
    </form>
</div>

<div class="sheet">
<table style="width: 100%">
    <thead>
        <tr>
            <th style="width:14%">ID Pesanan</th>
            <th style="width:15%">ID Pelanggan</th>
            <th style="width:15%">ID Barang</th>
            <th>Quantity</th>
            <th>Tanggal Pesanan</th>
            <th style="width:10%; text-align:center">Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($pesanan as $psn)
            <tr>
                <td>{{$psn->id_pesanan}}</td>
                <td>{{$psn->id_pelanggan}}</td>
                <td>{{$psn->id_barang}}</td>
                <td>{{$psn->qty}}</td>
                <td>{{$psn->tgl_pesan}}</td>
                <td class="action">
                    <form action="{{route('pesanan.edit', $psn->id)}}">
                        <button type="submit" class="edit">Edit</button>
                    </form>
                    <form 
                    action="{{route('pesanan.delete', $psn->id)}}"
                    method="POST" 
                    onsubmit="return confirm('Yakin ingin menghapus data ini? id item : {{$psn->id_pesanan}}');">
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