@extends('layouts.app')

@section('judul', 'Daftar')

@section('konten')
<div class="container">
  <div class="halaman-auth panel">
    <h1 class="h4 mb-1">Daftar Akun</h1>
    <p class="text-secondary">Buat akun mahasiswa untuk memesan makanan.</p>

    <form method="post" action="{{ route('register') }}">
      @csrf
      <div class="mb-3">
        <label class="form-label" for="nama">Nama lengkap</label>
        <input class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama') }}" required>
        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="mb-3">
        <label class="form-label" for="email">Email</label>
        <input class="form-control @error('email') is-invalid @enderror" type="email" id="email" name="email" value="{{ old('email') }}" required>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="mb-3">
        <label class="form-label" for="no_hp">Nomor HP</label>
        <input class="form-control @error('no_hp') is-invalid @enderror" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" required>
        @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="mb-3">
        <label class="form-label" for="password">Kata sandi</label>
        <input class="form-control @error('password') is-invalid @enderror" type="password" id="password" name="password" minlength="6" required>
        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="mb-3">
        <label class="form-label" for="password_confirmation">Ulangi kata sandi</label>
        <input class="form-control" type="password" id="password_confirmation" name="password_confirmation" required>
      </div>
      <button class="btn btn-primary w-100">Daftar</button>
    </form>
    <p class="text-center mt-3 mb-0">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
  </div>
</div>
@endsection
