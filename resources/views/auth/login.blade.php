@extends('layout')
@section('title', 'Masuk')
@section('isi')
<form method="post" class="kotak mx-auto" style="max-width:380px">@csrf
  <h2>Masuk pengelola</h2>
  @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
  <label class="form-label" for="u">Username</label><input id="u" class="form-control mb-3" name="username" value="{{ old('username') }}">
  <label class="form-label" for="p">Password</label><input id="p" type="password" class="form-control mb-3" name="password">
  <button class="btn btn-utama w-100">Masuk</button>
</form>
@endsection
