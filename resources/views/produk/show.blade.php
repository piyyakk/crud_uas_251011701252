@extends('layout')
@section('title', $produk->nama_produk)
@section('isi')
<div class="kotak row g-4">
  <div class="col-md-5"><img class="img-fluid" src="{{ asset('assets/images/'.$produk->gambar) }}" alt="{{ $produk->nama_produk }}"></div>
  <div class="col-md-7"><h2>{{ $produk->nama_produk }}</h2>
    <p><span class="harga d-inline-block">Rp{{ number_format($produk->harga, 0, ',', '.') }}</span></p>
    <p>ID produk: {{ $produk->id_produk }}<br>Kategori: {{ $produk->kategori }}<br>Stok: {{ $produk->stok }}</p>
    <a class="btn btn-outline-dark" href="{{ url()->previous() }}">Kembali</a></div>
</div>
@endsection
