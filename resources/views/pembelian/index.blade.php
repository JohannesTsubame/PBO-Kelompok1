<head>
    <link rel="stylesheet" href="{{asset('css/pembelian/index.css')}}"/>
</head>

<body>

<div class="TopBar">
    <a href="{{route('barang.index')}}" style="padding-left: 25px">Barang</a>
    <a href="{{route('pesanan.index')}}">Pesanan</a>
    <a href="{{route('pembelian.index')}}">Pembelian</a>
    <a href="{{route('pembeli.index')}}">Pembeli</a>
    <a href="{{route('supplier.index')}}">Supplier</a>
</div>

<div class="Main">
<div class ="Header">
    <h1>TABLE PEMBELIAN :</h1>

    <form action="{{ route('pembelian.add') }}" class="AddData" >
        <input type="submit" value="Add Data" >
    </form>
</div>

<div class="sheet">
<table style="width: 100%">
    <thead>
        <tr>
            <th style="width:14%">ID Pembelian</th>
            <th style="width:15%">ID Barang</th>
            <th style="width:15%">ID Supplier</th>
            <th>Quantity</th>
            <th>Tanggal Pembelian</th>
            <th style="width:10%; text-align:center">Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($pembelian as $pmb)
            <tr>
                <td>{{$pmb->id_pembelian}}</td>
                <td>{{$pmb->id_barang}}</td>
                <td>{{$pmb->id_supplier}}</td>
                <td>{{$pmb->qty}}</td>
                <td>{{$pmb->tgl}}</td>
                <td class="action">
                    <form action="{{route('pembelian.edit', $pmb->id)}}">
                        <button type="submit" class="edit">Edit</button>
                    </form>
                    <form 
                    action="{{route('pembelian.delete', $pmb->id)}}"
                    method="POST" 
                    onsubmit="return confirm('Yakin ingin menghapus data ini? id item : {{$pmb->id_pembelian}}');">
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