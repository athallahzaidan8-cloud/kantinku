@extends('layouts.app')

@section('judul', 'Halaman Tidak Ditemukan')

@section('konten')
<div class="container mt-5">
  <div class="panel text-center mx-auto" style="max-width:480px">
    <h1 class="h4">Halaman tidak ditemukan</h1>
    <p class="text-secondary">Halaman atau data yang kamu cari tidak ada, atau sudah dihapus.</p>
    <a class="btn btn-primary" href="{{ auth()->check() ? auth()->user()->halamanAwal() : route('beranda') }}">Kembali</a>
  </div>
</div>
@endsection
