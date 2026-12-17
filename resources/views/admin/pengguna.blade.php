@extends('layouts.app')

@section('judul', 'Data Pengguna')

@push('css')
  <link rel="stylesheet" href="{{ asset('assets/vendor/datatables/dataTables.bootstrap5.min.css') }}">
@endpush
@push('script-vendor')
  <script src="{{ asset('assets/vendor/datatables/dataTables.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/datatables/dataTables.bootstrap5.min.js') }}"></script>
@endpush

@section('kepala')
  <x-kepala-halaman judul="Data Pengguna" sub="Akun mahasiswa, penjual, dan admin" ikon="people">
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalPengguna" data-isi-form="#formPengguna" data-judul="Tambah Pengguna"
      data-action="{{ route('admin.pengguna.store') }}" data-method="POST" data-nilai='{"role":"penjual"}'>
      <i class="bi bi-plus-lg"></i> Tambah Pengguna
    </button>
  </x-kepala-halaman>
@endsection

@section('konten')
<div class="container mt-4">
  <div class="row g-2 mb-3">
    <div class="col-md-4">
      <select class="form-select" id="filterPeran" aria-label="Filter peran">
        <option value="">Semua peran</option>
        @foreach ($peran as $k => $v)
          <option value="{{ $v }}">{{ $v }}</option>
        @endforeach
      </select>
    </div>
  </div>

  {{-- Isi tabel diambil dalam bentuk JSON dari route admin.pengguna.data lalu ditampilkan oleh DataTables --}}
  <div class="tabel-panel">
    <table class="table align-middle w-100" id="tabelPengguna" data-url="{{ route('admin.pengguna.data') }}">
      <thead><tr><th>Nama</th><th>Email</th><th>No. HP</th><th>Peran</th><th class="text-end">Aksi</th></tr></thead>
      <tbody></tbody>
    </table>
  </div>
</div>

<div class="modal fade" id="modalPengguna" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" id="formPengguna" method="post" action="{{ route('admin.pengguna.store') }}">
      @csrf
      <input type="hidden" name="_method" value="POST">
      <div class="modal-header">
        <h2 class="modal-title h5">Tambah Pengguna</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label" for="nama">Nama</label>
          <input class="form-control" id="nama" name="nama" maxlength="100" required>
        </div>
        <div class="mb-3">
          <label class="form-label" for="email">Email</label>
          <input class="form-control" type="email" id="email" name="email" maxlength="100" required>
        </div>
        <div class="row">
          <div class="col-6 mb-3">
            <label class="form-label" for="no_hp">No. HP</label>
            <input class="form-control" id="no_hp" name="no_hp" required>
          </div>
          <div class="col-6 mb-3">
            <label class="form-label" for="role">Peran</label>
            <select class="form-select" id="role" name="role">
              @foreach ($peran as $k => $v)<option value="{{ $k }}">{{ $v }}</option>@endforeach
            </select>
          </div>
        </div>
        <div class="mb-1">
          <label class="form-label" for="password">Kata sandi</label>
          <input class="form-control" type="password" id="password" name="password" minlength="6" autocomplete="new-password">
          <div class="form-text">Saat mengubah data, kosongkan jika kata sandi tidak diganti.</div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
        <button class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>

{{-- Form hapus dipakai bersama oleh semua tombol Hapus di tabel --}}
<form method="post" id="formHapusPengguna" class="d-none">
  @csrf
  @method('DELETE')
</form>
@endsection
