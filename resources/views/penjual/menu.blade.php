@extends('layouts.app')

@section('judul', 'Kelola Menu')

@push('css')
  <link rel="stylesheet" href="{{ asset('assets/vendor/datatables/dataTables.bootstrap5.min.css') }}">
@endpush
@push('script-vendor')
  <script src="{{ asset('assets/vendor/datatables/dataTables.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/datatables/dataTables.bootstrap5.min.js') }}"></script>
@endpush

@section('konten')
<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Kelola Menu</h1>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalMenu" data-isi-form="#formMenu" data-judul="Tambah Menu"
      data-action="{{ route('penjual.menu.store') }}" data-method="POST" data-nilai='{"tersedia":1}'>
      <i class="bi bi-plus-lg"></i> Tambah Menu
    </button>
  </div>

  <div class="tabel-panel">
    <table class="table align-middle tabel-data" data-kosong="Belum ada menu. Tambahkan menu pertamamu.">
      <thead><tr><th>Menu</th><th>Kategori</th><th>Harga</th><th>Status</th><th class="text-end no-sort">Aksi</th></tr></thead>
      <tbody>
        @foreach ($menus as $m)
          <tr>
            <td style="min-width:200px">
              <div class="d-flex align-items-center gap-2">
                <img class="foto-kecil" src="{{ $m->fotoUrl() }}" alt="">
                {{ $m->nama_menu }}
              </div>
            </td>
            <td>{{ $m->kategori }}</td>
            <td class="text-nowrap" data-order="{{ $m->harga }}">{{ rupiah($m->harga) }}</td>
            <td>
              <form method="post" action="{{ route('penjual.menu.ketersediaan', $m) }}" class="m-0">
                @csrf
                @method('PATCH')
                <button class="btn btn-sm {{ $m->tersedia ? 'btn-outline-success' : 'btn-outline-secondary' }}">{{ $m->tersedia ? 'Tersedia' : 'Habis' }}</button>
              </form>
            </td>
            <td class="text-end text-nowrap">
              <button class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#modalMenu" data-isi-form="#formMenu" data-judul="Ubah Menu"
                data-action="{{ route('penjual.menu.update', $m) }}" data-method="PUT"
                data-nilai="{{ json_encode(['nama_menu' => $m->nama_menu, 'kategori' => $m->kategori, 'harga' => $m->harga, 'tersedia' => (int) $m->tersedia]) }}">Ubah</button>
              <form method="post" action="{{ route('penjual.menu.destroy', $m) }}" class="d-inline" data-konfirmasi="Hapus menu {{ $m->nama_menu }}?">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-light text-danger">Hapus</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="modalMenu" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" id="formMenu" method="post" action="{{ route('penjual.menu.store') }}" enctype="multipart/form-data">
      @csrf
      <input type="hidden" name="_method" value="POST">
      <div class="modal-header">
        <h2 class="modal-title h5">Tambah Menu</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label" for="nama_menu">Nama menu</label>
          <input class="form-control" id="nama_menu" name="nama_menu" maxlength="100" required>
        </div>
        <div class="row">
          <div class="col-6 mb-3">
            <label class="form-label" for="kategori">Kategori</label>
            <select class="form-select" id="kategori" name="kategori" required>
              @foreach ($kategori as $k)<option>{{ $k }}</option>@endforeach
            </select>
          </div>
          <div class="col-6 mb-3">
            <label class="form-label" for="harga">Harga (Rp)</label>
            <input class="form-control" type="number" id="harga" name="harga" min="500" step="500" required>
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label" for="foto">Foto (JPG, PNG, atau WEBP, maks. 2 MB)</label>
          <input class="form-control" type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp">
        </div>
        <div class="form-check">
          <input class="form-check-input" type="checkbox" id="tersedia" name="tersedia" value="1" checked>
          <label class="form-check-label" for="tersedia">Tersedia untuk dipesan</label>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
        <button class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>
@endsection
