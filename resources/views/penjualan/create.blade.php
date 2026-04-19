@extends('layouts.app')

@section('content')

<h2>Tambah Data</h2>

<form action="{{ route('penjualan.store') }}" method="POST">
@csrf

<input type="text" name="nama_produk" placeholder="Nama Produk">
<input type="number" name="jumlah" placeholder="Jumlah">
<input type="number" name="harga" placeholder="Harga">
<input type="date" name="tanggal">

<button class="btn btn-success">Simpan</button>
</form>

@endsection