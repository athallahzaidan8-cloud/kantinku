@extends('layouts.app')

@section('judul', 'Ringkasan')

@section('kepala')
  <x-kepala-halaman judul="Ringkasan" sub="Jumlah pengguna, tenant, dan pesanan terbaru" ikon="speedometer2" />
@endsection

@section('konten')
<div class="container mt-4">
  <div class="row g-3 mb-4">
    <div class="col-6 col-md-3"><div class="panel"><div class="small text-secondary">Mahasiswa</div><div class="angka-besar">{{ $hitung['mahasiswa'] }}</div></div></div>
    <div class="col-6 col-md-3"><div class="panel"><div class="small text-secondary">Penjual</div><div class="angka-besar">{{ $hitung['penjual'] }}</div></div></div>
    <div class="col-6 col-md-3"><div class="panel"><div class="small text-secondary">Tenant</div><div class="angka-besar">{{ $hitung['tenant'] }}</div></div></div>
    <div class="col-6 col-md-3"><div class="panel"><div class="small text-secondary">Pesanan hari ini</div><div class="angka-besar">{{ $hitung['pesanan_hari_ini'] }}</div></div></div>
  </div>

  <h2 class="h6">Pesanan terbaru</h2>
  <div class="tabel-panel table-responsive">
    <table class="table align-middle">
      <thead><tr><th>No.</th><th>Waktu</th><th>Pemesan</th><th>Tenant</th><th>Total</th><th>Status</th></tr></thead>
      <tbody>
        @forelse ($terbaru as $o)
          @php $s = $o->infoStatus(); @endphp
          <tr>
            <td>#{{ $o->id }}</td>
            <td class="text-nowrap">{{ $o->created_at->format('d/m/Y H:i') }}</td>
            <td>{{ $o->user->nama }}</td>
            <td>{{ $o->tenant->nama_tenant }}</td>
            <td class="text-nowrap">{{ rupiah($o->total) }}</td>
            <td><span class="badge text-bg-{{ $s['warna'] }}">{{ $s['label'] }}</span></td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada pesanan.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
