@extends('layouts.app')

@section('judul', 'Laporan Penjualan')

@push('css')
  <link rel="stylesheet" href="{{ asset('assets/vendor/datatables/dataTables.bootstrap5.min.css') }}">
@endpush
@push('script-vendor')
  <script src="{{ asset('assets/vendor/datatables/dataTables.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/datatables/dataTables.bootstrap5.min.js') }}"></script>
@endpush

@section('kepala')
  <x-kepala-halaman judul="Laporan Penjualan" sub="Pesanan selesai dan menu terlaris" ikon="graph-up" />
@endsection

@section('konten')
<div class="container mt-4">
  <form class="panel row g-2 align-items-end mb-3 mx-0" method="get" action="{{ route('penjual.laporan') }}">
    <div class="col-sm-4">
      <label class="form-label" for="dari">Dari tanggal</label>
      <input class="form-control" type="date" id="dari" name="dari" value="{{ $dari }}">
    </div>
    <div class="col-sm-4">
      <label class="form-label" for="sampai">Sampai tanggal</label>
      <input class="form-control" type="date" id="sampai" name="sampai" value="{{ $sampai }}">
    </div>
    <div class="col-sm-4"><button class="btn btn-primary w-100">Tampilkan</button></div>
  </form>

  <div class="row g-3 mb-3">
    <div class="col-6"><div class="panel"><div class="small text-secondary">Pesanan selesai</div><div class="angka-besar">{{ $total_pesanan }}</div></div></div>
    <div class="col-6"><div class="panel"><div class="small text-secondary">Total pendapatan</div><div class="angka-besar">{{ rupiah($total_pendapatan) }}</div></div></div>
  </div>

  <div class="row g-3">
    <div class="col-lg-7">
      <h2 class="h6">Rekap per hari</h2>
      <div class="tabel-panel">
        <table class="table tabel-data" data-urut="0,desc" data-kosong="Belum ada penjualan pada periode ini.">
          <thead><tr><th>Tanggal</th><th class="text-center">Pesanan</th><th class="text-end">Pendapatan</th></tr></thead>
          <tbody>
            @foreach ($harian as $h)
              <tr>
                <td data-order="{{ $h->tanggal }}">{{ date('d/m/Y', strtotime($h->tanggal)) }}</td>
                <td class="text-center">{{ $h->jumlah }}</td>
                <td class="text-end" data-order="{{ $h->pendapatan }}">{{ rupiah($h->pendapatan) }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
    <div class="col-lg-5">
      <h2 class="h6">Menu terlaris</h2>
      <div class="tabel-panel table-responsive">
        <table class="table">
          <thead><tr><th>Menu</th><th class="text-center">Terjual</th><th class="text-end">Pendapatan</th></tr></thead>
          <tbody>
            @forelse ($terlaris as $t)
              <tr>
                <td>{{ $t->nama_menu }}</td>
                <td class="text-center">{{ $t->terjual }}</td>
                <td class="text-end">{{ rupiah($t->pendapatan) }}</td>
              </tr>
            @empty
              <tr><td colspan="3" class="text-center text-secondary py-4">Belum ada data.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
