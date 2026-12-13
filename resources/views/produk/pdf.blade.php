<style>body{font-family:sans-serif;font-size:12px}table{width:100%;border-collapse:collapse}th,td{border:1px solid #333;padding:5px}img{width:45px}</style>
<h2>Laporan Data Produk Toko</h2>
<p>Nur Alifia (251011701252), dicetak {{ now('Asia/Jakarta')->format('d-m-Y H:i') }}</p>
<table><tr><th>ID</th><th>Gambar</th><th>Nama Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th></tr>
@foreach($produk as $p)<tr><td>{{ $p->id_produk }}</td>
<td>@if($p->gambar && is_file(public_path('assets/images/'.$p->gambar)) && !str_ends_with($p->gambar, 'webp'))<img src="{{ public_path('assets/images/'.$p->gambar) }}">@endif</td>
<td>{{ $p->nama_produk }}</td><td>{{ $p->kategori }}</td><td>Rp{{ number_format($p->harga, 0, ',', '.') }}</td><td>{{ $p->stok }}</td></tr>@endforeach
</table>
