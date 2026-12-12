@extends('layouts.app')

@section('judul', 'Masuk')

@section('konten')
<div class="container">
  <div class="halaman-auth panel">
    <h1 class="h4 mb-1">Masuk</h1>
    <p class="text-secondary">Masuk untuk mulai memesan makanan.</p>

    @error('login')
      <div class="alert alert-danger py-2">{{ $message }}</div>
    @enderror

    <form method="post" action="{{ route('login') }}" class="perlu-validasi" novalidate>
      @csrf
      <div class="mb-3">
        <label class="form-label" for="email">Email</label>
        <input class="form-control @error('email') is-invalid @enderror" type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
        <div class="invalid-feedback">@error('email'){{ $message }}@else Isi dengan alamat email yang benar.@enderror</div>
      </div>
      <div class="mb-3">
        <label class="form-label" for="password">Kata sandi</label>
        <input class="form-control @error('password') is-invalid @enderror" type="password" id="password" name="password" required>
        <div class="invalid-feedback">Kata sandi wajib diisi.</div>
      </div>
      <button class="btn btn-primary w-100">Masuk</button>
    </form>
    <p class="text-center mt-3 mb-0">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
  </div>
</div>
@endsection
