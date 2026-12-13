<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Beranda') - Rak Pensil</title>
<link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;600;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<style>{!! file_get_contents(public_path('css/app.css')) !!}</style>
</head>
<body>
<nav class="atas"><div class="container d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
  <a class="merek" href="{{ route('home') }}">Rak Pensil</a>
  <div class="menu d-flex flex-wrap align-items-center gap-3">
    <a href="{{ route('home') }}">Beranda</a>
    <a href="{{ route('home') }}#katalog">Katalog</a>
    <a href="#tentang">Tentang</a>
    @auth
      <a class="btn btn-sm btn-light" href="{{ route('produk.index') }}">Kelola produk</a>
      <form method="post" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-outline-light">Keluar</button></form>
    @else
      <a class="btn btn-sm btn-light" href="{{ route('login') }}">Login Admin</a>
    @endauth
  </div>
</div></nav>
<main class="container py-4">
  @if(session('ok'))<div class="alert alert-success">{{ session('ok') }}</div>@endif
  @yield('isi')
</main>
<footer id="tentang" class="bawah"><div class="container py-4">
  <div class="row g-3">
    <div class="col-md-4">
      <strong>Rak Pensil</strong>
      <p class="mb-0">Katalog toko alat tulis untuk mengecek harga dan stok sebelum belanja.</p>
    </div>
    <div class="col-md-4">
      <strong>Jam Operasional</strong>
      <p class="mb-0">Senin–Sabtu: 08.00–20.00 WIB<br>Minggu: 09.00–17.00 WIB</p>
    </div>
    <div class="col-md-4">
      <strong>Alamat</strong>
      <p class="mb-0">Jl. Contoh No. 12, Pamulang,<br>Tangerang Selatan</p>
    </div>
  </div>
  <small class="d-block mt-3">© 2026 Nur Alifia, 251011701252, 03SIFM003</small>
</div></footer>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
@stack('js')
</body></html>