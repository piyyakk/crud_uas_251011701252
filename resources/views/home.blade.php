@extends('layout')
@section('isi')
<section class="banner">
  <h1>Perlengkapan tulis untuk kuliah dan kerja</h1>
  <p>Lihat foto, harga, dan stok produk sebelum datang ke toko.</p>
  <form class="row g-2" action="{{ route('home') }}#katalog">
    <div class="col-md-6"><input class="form-control" name="cari" value="{{ request('cari') }}" placeholder="Cari nama produk"></div>
    <div class="col-md-4"><select class="form-select" name="kategori"><option value="">Semua kategori</option>
      @foreach($kategori as $k)<option @selected(request('kategori') === $k)>{{ $k }}</option>@endforeach</select></div>
    <div class="col-md-2"><button class="btn btn-warning fw-bold w-100">Cari</button></div>
  </form>
</section>
<div id="katalog" class="d-flex justify-content-between align-items-center mt-5 mb-3">
  <h2 class="mb-0">Produk terbaru</h2>
  @if(request('cari') || request('kategori'))<a href="{{ route('home') }}#katalog">Tampilkan semua</a>@endif
</div>
<div class="row g-4">
@forelse($produk->sortByDesc('id_produk') as $p)
  <div class="col-sm-6 col-lg-3"><article class="kartu">
    <img src="{{ asset('assets/images/'.$p->gambar) }}" alt="{{ $p->nama_produk }}">
    <div class="isi">
      <small>PRD-{{ str_pad($p->id_produk, 4, '0', STR_PAD_LEFT) }}, {{ $p->kategori }}</small>
      <h3>{{ $p->nama_produk }}</h3>
      <span class="harga">Rp{{ number_format($p->harga, 0, ',', '.') }}</span>
      <p>{{ $p->stok ? 'Stok: '.$p->stok : 'Stok habis' }}</p>
      <a class="btn btn-utama w-100 mt-auto" href="{{ route('detail', $p) }}">Lihat detail</a>
    </div>
  </article></div>
@empty
  <p>Produk tidak ditemukan. Coba kata kunci lain.</p>
@endforelse
</div>
@endsection