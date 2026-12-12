@extends('layouts.app')

@section('judul', 'Pesanan Saya')

@section('konten')
<div class="container mt-4">
  <h1 class="h4 mb-3">Pesanan Saya</h1>

  @if ($semua->isEmpty())
    <div class="panel text-center">
      <p class="text-secondary">Belum ada pesanan.</p>
      <a class="btn btn-primary" href="{{ route('beranda') }}">Mulai pesan</a>
    </div>
  @endif

  @if ($berjalan->isNotEmpty())
    <h2 class="h6 text-secondary mt-3">Sedang berjalan</h2>
    @foreach ($berjalan as $o)
      @include('pesanan.partials.kartu')
    @endforeach
  @endif

  @if ($riwayat->isNotEmpty())
    <h2 class="h6 text-secondary mt-4">Riwayat</h2>
    @foreach ($riwayat as $o)
      @include('pesanan.partials.kartu')
    @endforeach
  @endif
</div>
@endsection
