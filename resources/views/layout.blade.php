<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Rak Pensil')</title>
<link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;600;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
<nav class="atas"><div class="container d-flex justify-content-between align-items-center py-3">
  <a class="merek" href="{{ route('home') }}">Rak Pensil</a>
  <div class="d-flex gap-2">
  @auth
    <a class="btn btn-sm btn-light" href="{{ route('produk.index') }}">Kelola produk</a>
    <form method="post" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-outline-light">Keluar</button></form>
  @else
    <a class="btn btn-sm btn-light" href="{{ route('login') }}">Masuk</a>
  @endauth
  </div>
</div></nav>
<main class="container py-4">
  @if(session('ok'))<div class="alert alert-success">{{ session('ok') }}</div>@endif
  @yield('isi')
</main>
<footer class="container py-4 small text-secondary">Nur Alifia, 251011701252, 03SIFM003</footer>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
@stack('js')
</body></html>
