@extends('layouts.app')

@section('judul', $tenant->nama_tenant)

@section('konten')
<div class="container mt-4">
  <a class="small text-secondary text-decoration-none" href="{{ route('beranda') }}"><i class="bi bi-arrow-left"></i> Kembali ke daftar tenant</a>
  <h1 class="judul-tenant mt-2 mb-1">{{ $tenant->nama_tenant }}</h1>
  <p class="text-secondary mb-3">
    <i class="bi bi-geo-alt"></i> {{ $tenant->lokasi }} &nbsp;
    <i class="bi bi-clock"></i> {{ $tenant->jamOperasional() }}
  </p>

  @unless ($tenant->buka())
    <div class="alert alert-warning">Tenant ini sedang tutup, jadi belum bisa menerima pesanan.</div>
  @endunless

  <div class="row g-2 mb-3">
    <div class="col-md-8">
      <input class="form-control" type="search" id="cariMenu" placeholder="Cari menu di tenant ini">
    </div>
    <div class="col-md-4">
      <select class="form-select" id="filterKategori" aria-label="Filter kategori">
        <option value="">Semua kategori</option>
        @foreach ($kategori as $k)
          <option value="{{ $k }}">{{ $k }}</option>
        @endforeach
      </select>
    </div>
  </div>

  <div class="row g-3" id="daftarMenu" data-url-keranjang="{{ route('keranjang.ubah') }}" data-url-login="{{ route('login') }}">
    @foreach ($menus as $m)
      <div class="col-6 col-md-4 col-lg-3 item-menu" data-nama="{{ mb_strtolower($m->nama_menu) }}" data-kategori="{{ $m->kategori }}">
        <div class="kartu {{ $m->tersedia ? '' : 'habis' }}">
          <img src="{{ $m->fotoUrl() }}" alt="{{ $m->nama_menu }}">
          <div class="isi">
            <div class="small text-secondary">{{ $m->kategori }}</div>
            <h2 class="h6 mb-2">{{ $m->nama_menu }}</h2>
            <div class="mt-auto d-flex justify-content-between align-items-center gap-1">
              <span class="harga">{{ rupiah($m->harga) }}</span>
              @if (!$m->tersedia)
                <span class="small text-secondary">Habis</span>
              @elseif ($tenant->buka() && $bisa_pesan)
                <button class="btn btn-primary btn-sm tombol-tambah" data-id="{{ $m->id }}">Tambah</button>
              @endif
            </div>
          </div>
        </div>
      </div>
    @endforeach
  </div>

  <div id="menuKosong" class="panel text-center text-secondary {{ $menus->isNotEmpty() ? 'd-none' : '' }}">Menu tidak ditemukan.</div>
</div>
@endsection
