@extends('layout')
@section('title', 'Kelola Produk')
@section('isi')
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3"><h2>Data produk</h2>
  <div><a class="btn btn-outline-dark" href="{{ route('produk.pdf') }}">Unduh PDF</a>
  <a class="btn btn-utama" href="{{ route('produk.create') }}">Tambah produk</a></div></div>
<div class="kotak table-responsive"><table id="tabel" class="table align-middle">
<thead><tr><th>ID</th><th>Gambar</th><th>Nama produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead>
<tbody>@foreach($produk as $p)<tr>
  <td>{{ $p->id_produk }}</td>
  <td><img class="mini" src="{{ asset('assets/images/'.$p->gambar) }}" alt=""></td>
  <td>{{ $p->nama_produk }}</td><td>{{ $p->kategori }}</td>
  <td data-order="{{ $p->harga }}">Rp{{ number_format($p->harga, 0, ',', '.') }}</td><td>{{ $p->stok }}</td>
  <td class="text-nowrap">
    <a class="btn btn-sm btn-outline-secondary" href="{{ route('produk.show', $p) }}">Lihat</a>
    <a class="btn btn-sm btn-outline-primary" href="{{ route('produk.edit', $p) }}">Ubah</a>
    <form class="d-inline" method="post" action="{{ route('produk.destroy', $p) }}" onsubmit="return confirm('Hapus produk ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form>
  </td></tr>@endforeach</tbody>
</table></div>
@endsection
@push('js')<script>new DataTable('#tabel');</script>@endpush
