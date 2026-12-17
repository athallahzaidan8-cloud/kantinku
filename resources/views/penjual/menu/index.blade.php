@extends('layouts.app')

@section('judul', 'Kelola Menu')

@push('css')
  <link rel="stylesheet" href="{{ asset('assets/vendor/datatables/dataTables.bootstrap5.min.css') }}">
@endpush
@push('script-vendor')
  <script src="{{ asset('assets/vendor/datatables/dataTables.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/datatables/dataTables.bootstrap5.min.js') }}"></script>
@endpush

@section('kepala')
  <x-kepala-halaman judul="Kelola Menu" ikon="journal-text"
    :sub="$tenant->nama_tenant . ' · ' . $menus->count() . ' menu, ' . $menus->where('tersedia', true)->count() . ' tersedia'">
    <a class="btn btn-primary" href="{{ route('penjual.menu.create') }}"><i class="bi bi-plus-lg"></i> Tambah Menu</a>
  </x-kepala-halaman>
@endsection

@section('konten')
<div class="container mt-4">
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
              <a class="btn btn-sm btn-light" href="{{ route('penjual.menu.edit', $m) }}">Ubah</a>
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
@endsection
