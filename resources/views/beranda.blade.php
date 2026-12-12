@extends('layouts.app')

@section('judul', 'Beranda')
@section('kelas_body', 'beranda')

@section('konten')
<section class="hero">
  <div class="hero-air" aria-hidden="true">KANTINKU</div>
  <div class="container text-center">
    <p class="hero-label">Kantin Telkom University</p>
    <h1 class="hero-judul">Pesan Dulu</h1>
    <div class="hero-sub">Tinggal ambil, tanpa antre</div>
    <div class="hero-poin">
      <span>Pilih Jam Ambil</span><i class="titik"></i><span>Tunai atau QRIS</span><i class="titik"></i><span>Tanpa Ongkir</span>
    </div>
    <a class="btn btn-primary btn-lg px-4" href="#tenant">Lihat Tenant <i class="bi bi-arrow-right ms-1"></i></a>

    <div class="hero-gambar">
      <div id="carouselPromo" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
          <button type="button" data-bs-target="#carouselPromo" data-bs-slide-to="0" class="active" aria-label="Slide 1"></button>
          <button type="button" data-bs-target="#carouselPromo" data-bs-slide-to="1" aria-label="Slide 2"></button>
          <button type="button" data-bs-target="#carouselPromo" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
          <div class="carousel-item active">
            <img src="{{ asset('assets/img/banner-1.jpg') }}" class="banner" alt="">
            <div class="carousel-caption">
              <h2>Nggak perlu antre lagi</h2>
              <p class="mb-0">Pesan sebelum jam istirahat, makananmu disiapkan lebih dulu.</p>
            </div>
          </div>
          <div class="carousel-item">
            <img src="{{ asset('assets/img/banner-2.jpg') }}" class="banner" alt="">
            <div class="carousel-caption">
              <h2>Tentukan jam ambilmu</h2>
              <p class="mb-0">Pilih jam sesuai jadwal kuliah, makanan disiapkan tepat waktu.</p>
            </div>
          </div>
          <div class="carousel-item">
            <img src="{{ asset('assets/img/banner-3.jpg') }}" class="banner" alt="">
            <div class="carousel-caption">
              <h2>Tanpa ongkir, tanpa biaya layanan</h2>
              <p class="mb-0">Bayar tunai di tenant atau lewat QRIS milik penjual.</p>
            </div>
          </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselPromo" data-bs-slide="prev" aria-label="Sebelumnya">
          <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselPromo" data-bs-slide="next" aria-label="Berikutnya">
          <span class="carousel-control-next-icon"></span>
        </button>
      </div>
    </div>
  </div>
</section>

<section class="bagian-kuning" id="tenant">
  <div class="container">
    <div class="row g-4 g-lg-5">
      <div class="col-lg-4">
        <div class="sisi-lengket">
          <h2 class="judul-bagian">Pilih Tenant</h2>
          <p class="mb-4">Lihat menu dan harga tiap tenant sebelum datang ke kantin. Cari nama tenant atau menu favoritmu.</p>
          <form class="d-flex gap-2 cari-bulat" method="get" action="{{ route('beranda') }}#tenant">
            <input class="form-control" type="search" name="cari" value="{{ $cari }}" placeholder="Cari tenant atau menu">
            <button class="btn btn-primary">Cari</button>
          </form>
          @if ($cari !== '')
            <a class="d-inline-block small fw-semibold mt-3 text-reset" href="{{ route('beranda') }}#tenant"><i class="bi bi-x-circle"></i> Hapus pencarian</a>
          @endif
        </div>
      </div>

      <div class="col-lg-8">
        @if ($tenants->isEmpty())
          <div class="panel text-center text-secondary">Tidak ada tenant atau menu yang cocok dengan pencarian "{{ $cari }}".</div>
        @endif

        <div class="row g-3 g-md-4 grid-tenant">
          @foreach ($tenants as $t)
            <div class="col-6">
              <a class="kartu kartu-tenant {{ $t->buka() ? '' : 'habis' }}" href="{{ route('tenant.show', $t) }}">
                <div class="bingkai">
                  <img src="{{ \App\Models\Menu::alamatFoto($t->foto) }}" alt="">
                  <span class="label-status">
                    @if ($t->buka())
                      <i class="bi bi-circle-fill text-success"></i> Buka &middot; {{ $t->jumlah_menu }} menu
                    @else
                      <i class="bi bi-circle-fill text-danger"></i> Tutup
                    @endif
                  </span>
                </div>
                <div class="isi">
                  <h3 class="nama-tenant">{{ $t->nama_tenant }}</h3>
                  <div class="small text-secondary"><i class="bi bi-geo-alt"></i> {{ $t->lokasi }}</div>
                  <div class="small text-secondary"><i class="bi bi-clock"></i> {{ $t->jamOperasional() }}</div>
                </div>
              </a>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</section>

<section class="bagian-merah">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="judul-bagian">Cara Pesan</h2>
      <div class="sub-bagian">Empat langkah, tanpa antre</div>
    </div>
    <div class="row g-4 g-lg-5 align-items-center">
      <div class="col-lg-4 langkah-kiri">
        <div class="langkah">
          <span class="ikon"><i class="bi bi-search"></i></span>
          <div><h3>Pilih menu</h3><p>Lihat menu dan harga tiap tenant sebelum ke kantin.</p></div>
        </div>
        <div class="langkah">
          <span class="ikon"><i class="bi bi-clock"></i></span>
          <div><h3>Tentukan jam ambil</h3><p>Pilih jam sesuai jadwal kuliahmu, tiap 15 menit.</p></div>
        </div>
      </div>
      <div class="col-lg-4 text-center">
        <img class="piring" src="{{ asset('uploads/menu/soto_ayam.jpg') }}" alt="Soto ayam">
      </div>
      <div class="col-lg-4">
        <div class="langkah">
          <span class="ikon"><i class="bi bi-qr-code"></i></span>
          <div><h3>Bayar tunai atau QRIS</h3><p>Kode QRIS muncul setelah penjual menerima pesananmu.</p></div>
        </div>
        <div class="langkah">
          <span class="ikon"><i class="bi bi-bell"></i></span>
          <div><h3>Ambil tanpa antre</h3><p>Kamu dapat notifikasi saat makanan sudah siap diambil.</p></div>
        </div>
      </div>
    </div>
  </div>
</section>

@if ($favorit->isNotEmpty())
<section class="bagian-menu">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="judul-bagian">Menu Favorit</h2>
      <div class="sub-bagian">Paling sering dipesan</div>
    </div>
    <div class="row g-3 g-md-4 grid-menu">
      @foreach ($favorit as $m)
        <div class="col-6 col-md-3">
          <a class="menu-pilihan" href="{{ route('tenant.show', $m->tenant_id) }}">
            <div class="bingkai"><img src="{{ $m->fotoUrl() }}" alt="{{ $m->nama_menu }}"></div>
            <div class="nama-tenant">{{ $m->nama_menu }}</div>
            <div class="small text-secondary mb-1">{{ $m->tenant->nama_tenant }}</div>
            <div class="harga">{{ rupiah($m->harga) }}</div>
          </a>
        </div>
      @endforeach
    </div>
  </div>
</section>
@endif

<section class="bagian-ajak">
  <div class="container">
    <div class="row g-4 g-lg-5 align-items-center">
      <div class="col-lg-6">
        <h2 class="judul-bagian">Lapar Sebelum Kelas?</h2>
        <p class="mb-4" style="max-width:440px">Pesan sekarang, pilih jam ambil, lalu datang saat makananmu sudah siap. Tanpa ongkir dan tanpa biaya layanan.</p>
        <div class="d-flex flex-wrap gap-2">
          @auth
            <a class="btn btn-primary btn-lg px-4" href="#tenant">Pesan Sekarang</a>
            <a class="btn btn-light btn-lg px-4" href="{{ route('pesanan.index') }}">Pesanan Saya</a>
          @else
            <a class="btn btn-primary btn-lg px-4" href="{{ route('register') }}">Daftar Sekarang</a>
            <a class="btn btn-light btn-lg px-4" href="{{ route('login') }}">Masuk</a>
          @endauth
        </div>
      </div>
      <div class="col-lg-6">
        <div class="bingkai-ajak">
          <div class="bayangan"></div>
          <img src="{{ asset('uploads/menu/ayam_katsu.jpg') }}" alt="Chicken katsu">
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
