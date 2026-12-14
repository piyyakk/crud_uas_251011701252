<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk - Rak Pensil</title>
  <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;600;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>{!! file_get_contents(public_path('css/app.css')) !!}</style>
</head>
<body>
  <main class="d-flex align-items-center justify-content-center p-3">
    <form method="post" action="{{ route('login') }}" class="kotak w-100" style="max-width:380px">
      @csrf
      <h2>Masuk pengelola</h2>
      @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
      @endif
      <label class="form-label" for="u">Username</label>
      <input id="u" class="form-control mb-3" name="username" value="{{ old('username') }}">
      <label class="form-label" for="p">Password</label>
      <input id="p" type="password" class="form-control mb-3" name="password">
      <button class="btn btn-utama w-100">Masuk</button>
      <a class="d-block text-center mt-3" href="{{ route('home') }}">Kembali ke beranda</a>
    </form>
  </main>
</body>
</html>