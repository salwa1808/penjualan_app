@extends('layouts.app')

@section('content')

<h2>Data Penjualan</h2>

<a href="{{ route('penjualan.create') }}" class="btn btn-primary">Tambah</a>

<table>
<tr>
    <th>Produk</th>
    <th>Jumlah</th>
    <th>Harga</th>
    <th>Tanggal</th>
    <th>Aksi</th>
</tr>

@foreach($data as $d)
<tr>
    <td>{{ $d->nama_produk }}</td>
    <td>{{ $d->jumlah }}</td>
    <td>{{ $d->harga }}</td>
    <td>{{ $d->tanggal }}</td>
    <td>
        <a href="{{ route('penjualan.edit',$d->id) }}" class="btn btn-warning">Edit</a>

        <form action="{{ route('penjualan.destroy',$d->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger">Hapus</button>
        </form>
    </td>
</tr>
@endforeach

</table>

@endsection