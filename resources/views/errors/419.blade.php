@extends('layouts.app')

@section('judul', 'Sesi Berakhir')

@section('konten')
<div class="container mt-5">
  <div class="panel text-center mx-auto" style="max-width:480px">
    <h1 class="h4">Sesi formulir sudah tidak berlaku</h1>
    <p class="text-secondary">Halaman terlalu lama dibiarkan terbuka. Muat ulang halaman lalu coba lagi.</p>
    <a class="btn btn-primary" href="{{ url()->previous() }}">Muat ulang</a>
  </div>
</div>
@endsection
