@extends('layouts.app')

@section('judul', 'Data Tenant')

@push('css')
  <link rel="stylesheet" href="{{ asset('assets/vendor/datatables/dataTables.bootstrap5.min.css') }}">
@endpush
@push('script-vendor')
  <script src="{{ asset('assets/vendor/datatables/dataTables.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/datatables/dataTables.bootstrap5.min.js') }}"></script>
@endpush

@section('kepala')
  <x-kepala-halaman judul="Data Tenant" sub="Tenant kantin dan pemiliknya" ikon="shop">
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTenant" data-isi-form="#formTenant" data-judul="Tambah Tenant"
      data-action="{{ route('admin.tenant.store') }}" data-method="POST" data-nilai='{"jam_buka":"07:00","jam_tutup":"17:00","status":"buka"}'>
      <i class="bi bi-plus-lg"></i> Tambah Tenant
    </button>
  </x-kepala-halaman>
@endsection

@section('konten')
<div class="container mt-4">
  <div class="tabel-panel">
    <table class="table align-middle tabel-data" data-kosong="Belum ada tenant.">
      <thead><tr><th>Tenant</th><th>Pemilik</th><th>Lokasi</th><th>Jam</th><th>Menu</th><th>Status</th><th class="text-end no-sort">Aksi</th></tr></thead>
      <tbody>
        @foreach ($tenants as $t)
          <tr>
            <td>{{ $t->nama_tenant }}</td>
            <td>{{ $t->user->nama }}</td>
            <td>{{ $t->lokasi }}</td>
            <td class="text-nowrap">{{ $t->jamOperasional() }}</td>
            <td>{{ $t->menus_count }}</td>
            <td class="{{ $t->buka() ? 'text-success' : 'text-danger' }}">{{ $t->buka() ? 'Buka' : 'Tutup' }}</td>
            <td class="text-end text-nowrap">
              <button class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#modalTenant" data-isi-form="#formTenant" data-judul="Ubah Tenant"
                data-action="{{ route('admin.tenant.update', $t) }}" data-method="PUT"
                data-nilai="{{ json_encode(['user_id' => $t->user_id, 'nama_tenant' => $t->nama_tenant, 'lokasi' => $t->lokasi, 'jam_buka' => substr($t->jam_buka, 0, 5), 'jam_tutup' => substr($t->jam_tutup, 0, 5), 'status' => $t->status]) }}">Ubah</button>
              <form method="post" action="{{ route('admin.tenant.destroy', $t) }}" class="d-inline" data-konfirmasi="Hapus tenant {{ $t->nama_tenant }}?">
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

<div class="modal fade" id="modalTenant" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" id="formTenant" method="post" action="{{ route('admin.tenant.store') }}">
      @csrf
      <input type="hidden" name="_method" value="POST">
      <div class="modal-header">
        <h2 class="modal-title h5">Tambah Tenant</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label" for="nama_tenant">Nama tenant</label>
          <input class="form-control" id="nama_tenant" name="nama_tenant" maxlength="100" required>
        </div>
        <div class="mb-3">
          <label class="form-label" for="user_id">Akun penjual</label>
          <select class="form-select" id="user_id" name="user_id" required>
            <option value="">Pilih akun penjual</option>
            @foreach ($penjual as $p)
              <option value="{{ $p->id }}">{{ $p->nama }}</option>
            @endforeach
          </select>
          <div class="form-text">Belum ada akunnya? Buat dulu di Data Pengguna dengan peran penjual.</div>
        </div>
        <div class="mb-3">
          <label class="form-label" for="lokasi">Lokasi</label>
          <input class="form-control" id="lokasi" name="lokasi" maxlength="100" required>
        </div>
        <div class="row">
          <div class="col-4 mb-3">
            <label class="form-label" for="jam_buka">Jam buka</label>
            <input class="form-control" type="time" id="jam_buka" name="jam_buka" required>
          </div>
          <div class="col-4 mb-3">
            <label class="form-label" for="jam_tutup">Jam tutup</label>
            <input class="form-control" type="time" id="jam_tutup" name="jam_tutup" required>
          </div>
          <div class="col-4 mb-3">
            <label class="form-label" for="status">Status</label>
            <select class="form-select" id="status" name="status">
              <option value="buka">Buka</option>
              <option value="tutup">Tutup</option>
            </select>
          </div>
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
