@extends('layout')
@section('title', $produk->exists ? 'Ubah Produk' : 'Tambah Produk')
@section('isi')
<form method="post" enctype="multipart/form-data" class="kotak mx-auto" style="max-width:560px" novalidate
  action="{{ $produk->exists ? route('produk.update', $produk) : route('produk.store') }}">
  @csrf @if($produk->exists) @method('PUT') @endif
  <h2>{{ $produk->exists ? 'Ubah produk #'.$produk->id_produk : 'Tambah produk' }}</h2>
  @foreach(['nama_produk' => 'Nama produk', 'kategori' => 'Kategori', 'harga' => 'Harga (Rp)', 'stok' => 'Stok'] as $f => $label)
    <div class="mb-3"><label class="form-label" for="{{ $f }}">{{ $label }}</label>
    <input id="{{ $f }}" name="{{ $f }}" type="{{ in_array($f, ['harga','stok']) ? 'number' : 'text' }}"
      class="form-control @error($f) is-invalid @enderror" value="{{ old($f, $produk->$f) }}">
    @error($f)<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
  @endforeach
  <label class="form-label" for="gambar">Gambar (maks. 2 MB)</label>
  <input id="gambar" type="file" name="gambar" accept="image/*" class="form-control @error('gambar') is-invalid @enderror">
  @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
  <button class="btn btn-utama mt-3">Simpan produk</button>
  <a class="btn btn-link mt-3" href="{{ route('produk.index') }}">Batal</a>
</form>
@endsection
