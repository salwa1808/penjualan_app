@extends('layouts.app')

@section('content')

<h2>Edit Data</h2>

<form action="{{ route('penjualan.update',$penjualan->id) }}" method="POST">
@csrf
@method('PUT')

<input type="text" name="nama_produk" value="{{ $penjualan->nama_produk }}">
<input type="number" name="jumlah" value="{{ $penjualan->jumlah }}">
<input type="number" name="harga" value="{{ $penjualan->harga }}">
<input type="date" name="tanggal" value="{{ $penjualan->tanggal }}">

<button class="btn btn-primary">Update</button>
</form>

@endsection