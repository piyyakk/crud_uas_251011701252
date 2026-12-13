@extends('layout')
@section('isi')
<h1>Alat tulis untuk kuliah dan kerja</h1>
<p class="text-secondary">Cek harga dan stok sebelum datang ke toko.</p>
<form class="row g-2 mb-4">
  <div class="col-md-6"><input class="form-control" name="cari" value="{{ request('cari') }}" placeholder="Cari nama produk"></div>
  <div class="col-md-4"><select class="form-select" name="kategori"><option value="">Semua kategori</option>
    @foreach($kategori as $k)<option @selected(request('kategori') === $k)>{{ $k }}</option>@endforeach</select></div>
  <div class="col-md-2"><button class="btn btn-utama w-100">Cari</button></div>
</form>
<div class="row g-4">
@forelse($produk as $p)
  <div class="col-6 col-lg-4"><a class="barang" href="{{ route('detail', $p) }}">
    <img src="{{ asset('assets/images/'.$p->gambar) }}" alt="{{ $p->nama_produk }}">
    <span class="harga">Rp{{ number_format($p->harga, 0, ',', '.') }}</span>
    <strong>{{ $p->nama_produk }}</strong>
    <small>{{ $p->kategori }}, {{ $p->stok ? 'stok '.$p->stok : 'stok habis' }}</small>
  </a></div>
@empty
  <p>Produk tidak ditemukan. Coba kata kunci lain.</p>
@endforelse
</div>
@endsection
