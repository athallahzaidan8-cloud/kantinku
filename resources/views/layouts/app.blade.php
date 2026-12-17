@php
    $u = auth()->user();
    $role = $u->role ?? 'tamu';

    // Menu navbar sesuai peran: [nama route, teks, pola route yang dianggap aktif]
    $nav = [
        'tamu'      => [['beranda', 'Beranda', 'beranda']],
        'mahasiswa' => [['beranda', 'Beranda', 'beranda'], ['pesanan.index', 'Pesanan Saya', 'pesanan.*']],
        'penjual'   => [['penjual.index', 'Pesanan Masuk', 'penjual.index'], ['penjual.menu.index', 'Kelola Menu', 'penjual.menu.*'], ['penjual.laporan', 'Laporan Penjualan', 'penjual.laporan']],
        'admin'     => [['admin.index', 'Ringkasan', 'admin.index'], ['admin.tenant.index', 'Data Tenant', 'admin.tenant.*'], ['admin.pengguna.index', 'Data Pengguna', 'admin.pengguna.*']],
    ][$role];

    // Penjual dan admin memakai header panel yang berbeda dari halaman pembeli
    $panel = in_array($role, ['penjual', 'admin']);

    $halaman_awal = $u ? $u->halamanAwal() : route('beranda');
    $jumlah_keranjang = $role === 'mahasiswa' ? \App\Http\Controllers\KeranjangController::jumlahItem() : 0;
@endphp
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('judul', 'KantinKu') - KantinKu</title>
  <link rel="icon" href="{{ asset('assets/img/favicon.svg') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendor/icons/bootstrap-icons.min.css') }}">
  @stack('css')
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body class="@yield('kelas_body') {{ $panel ? 'halaman-panel' : '' }}">

<nav class="navbar navbar-expand-lg fixed-top nav-kantin">
  <div class="container">
    <a class="navbar-brand logo" href="{{ $halaman_awal }}">KantinKu</a>
    @if ($panel)
      <span class="label-panel">Panel {{ ucfirst($role) }}</span>
    @endif
    @if ($role === 'mahasiswa')
      <div class="d-flex gap-2 ms-auto me-2 me-lg-0 ms-lg-2 order-lg-last">
        <a class="btn btn-light" href="{{ route('keranjang.index') }}" aria-label="Keranjang">
          <i class="bi bi-bag"></i><span class="d-none d-lg-inline"> Keranjang</span>
          <span class="badge rounded-pill text-bg-primary jumlah-keranjang">{{ $jumlah_keranjang ?: '' }}</span>
        </a>
        <div class="dropdown">
          <button class="btn btn-light" id="tombolNotif" type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" aria-label="Notifikasi"
            data-url="{{ route('notifikasi.index') }}" data-url-dibaca="{{ route('notifikasi.dibaca') }}">
            <i class="bi bi-bell"></i>
            <span class="badge rounded-pill text-bg-primary" id="jumlahNotif"></span>
          </button>
          <div class="dropdown-menu dropdown-menu-end kotak-notif">
            <div class="px-3 py-2 fw-semibold border-bottom">Notifikasi</div>
            <div id="daftarNotif"></div>
            <button class="btn btn-link btn-sm w-100 d-none" id="izinNotif" type="button">Aktifkan notifikasi browser</button>
          </div>
        </div>
      </div>
    @endif
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navUtama" aria-label="Buka menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navUtama">
      <ul class="navbar-nav me-auto ms-lg-4">
        @foreach ($nav as [$rute, $teks, $pola])
          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs($pola) ? 'active' : '' }}" href="{{ route($rute) }}">{{ $teks }}</a>
          </li>
        @endforeach
      </ul>
      <div class="d-flex align-items-lg-center gap-2 pb-2 pb-lg-0">
        @auth
          <span class="nama-pengguna d-none d-lg-inline ms-2">{{ $u->nama }}</span>
          <form method="post" action="{{ route('logout') }}" class="m-0">
            @csrf
            <button class="btn btn-outline-secondary btn-sm">Keluar</button>
          </form>
        @else
          <a class="btn btn-light" href="{{ route('login') }}">Masuk</a>
          <a class="btn btn-primary" href="{{ route('register') }}">Daftar</a>
        @endauth
      </div>
    </div>
  </div>
</nav>

<main>
  @yield('kepala')

  @if (session('pesan'))
    <div class="container mt-3 pesan-kilat">
      <div class="alert alert-{{ session('pesan')['tipe'] }} alert-dismissible fade show mb-0" role="alert">
        {{ session('pesan')['isi'] }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
      </div>
    </div>
  @endif

  {{-- Error validasi dari form di dalam modal (form di halaman sendiri menampilkan error di bawah kolomnya) --}}
  @if ($errors->any() && !request()->routeIs('login', 'register', 'checkout.*', 'penjual.menu.create', 'penjual.menu.edit'))
    <div class="container mt-3 pesan-kilat">
      <div class="alert alert-danger alert-dismissible fade show mb-0" role="alert">
        @foreach ($errors->all() as $galat)
          <div>{{ $galat }}</div>
        @endforeach
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
      </div>
    </div>
  @endif

  @yield('konten')
</main>

<footer class="kaki">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-5">
        <a class="logo text-decoration-none" href="{{ $halaman_awal }}">KantinKu</a>
        <p class="mt-3 mb-0" style="max-width:340px">Website pre-order makanan kantin Telkom University. Pesan dulu, ambil tanpa antre.</p>
      </div>
      <div class="col-6 col-lg-3">
        <h2>Halaman</h2>
        <ul>
          @foreach ($nav as [$rute, $teks])
            <li><a href="{{ route($rute) }}">{{ $teks }}</a></li>
          @endforeach
          @guest
            <li><a href="{{ route('login') }}">Masuk</a></li>
            <li><a href="{{ route('register') }}">Daftar</a></li>
          @endguest
        </ul>
      </div>
      <div class="col-6 col-lg-4">
        <h2>Tentang</h2>
        <ul>
          <li>Tugas Besar Pemrograman Web</li>
          <li>Kelompok 8</li>
          <li>S1 Teknologi Informasi, Telkom University</li>
          <li>Dibangun dengan Laravel {{ app()->version() }}</li>
        </ul>
      </div>
    </div>
    <div class="garis-bawah d-flex flex-column flex-md-row justify-content-between gap-1">
      <span>&copy; {{ date('Y') }} KantinKu</span>
      <span>Tanpa ongkir, tanpa antre.</span>
    </div>
  </div>
  <div class="tanda-air" aria-hidden="true">KANTINKU</div>
</footer>

<div class="toast-container position-fixed bottom-0 end-0 p-3">
  <div id="toastInfo" class="toast" role="status" data-bs-delay="2500">
    <div class="toast-body"></div>
  </div>
  <a id="toastNotif" class="toast text-decoration-none" role="alert" data-bs-delay="9000" href="#">
    <div class="toast-header">
      <i class="bi bi-bell-fill me-2 text-primary"></i>
      <strong class="me-auto">KantinKu</strong>
    </div>
    <div class="toast-body"></div>
  </a>
</div>

<script src="{{ asset('assets/vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('assets/vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
@stack('script-vendor')
<script src="{{ asset('assets/js/app.js') }}"></script>
@stack('script')
</body>
</html>
