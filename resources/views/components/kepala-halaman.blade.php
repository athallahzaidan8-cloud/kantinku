{{-- Header halaman panel penjual dan admin.
     jenis: kelola (cokelat), tambah (merah), ubah (kuning) --}}
@props(['judul', 'sub' => null, 'ikon' => null, 'foto' => null, 'jenis' => 'kelola', 'kembali' => null, 'teksKembali' => 'Kembali'])

<header {{ $attributes->class(['kepala-halaman', 'kepala-' . $jenis]) }}>
  <div class="container">
    @if ($kembali)
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-3">
          <li class="breadcrumb-item"><a href="{{ $kembali }}"><i class="bi bi-arrow-left"></i> {{ $teksKembali }}</a></li>
          <li class="breadcrumb-item active" aria-current="page">{{ $judul }}</li>
        </ol>
      </nav>
    @endif
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
      <div class="d-flex align-items-center gap-3">
        @if ($foto)
          <img class="kepala-foto" src="{{ $foto }}" alt="">
        @elseif ($ikon)
          <span class="kepala-ikon" aria-hidden="true"><i class="bi bi-{{ $ikon }}"></i></span>
        @endif
        <div>
          <h1>{{ $judul }}</h1>
          @if ($sub)<p class="mb-0">{{ $sub }}</p>@endif
        </div>
      </div>
      @if ($slot->isNotEmpty())
        <div class="kepala-aksi">{{ $slot }}</div>
      @endif
    </div>
  </div>
</header>
