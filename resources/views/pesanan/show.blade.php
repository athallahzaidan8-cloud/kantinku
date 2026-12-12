@extends('layouts.app')

@section('judul', 'Detail Pesanan')

@php
    $s = $order->infoStatus();
    $b = $order->infoBayar();
    $batal = $order->status === 'dibatalkan';
    $qris = $order->qris();
@endphp

@section('konten')
<div class="container mt-4" style="max-width:720px">
  <a class="small text-secondary text-decoration-none" href="{{ route('pesanan.index') }}"><i class="bi bi-arrow-left"></i> Pesanan Saya</a>
  <h1 class="h4 mt-2 mb-3">Pesanan #{{ $order->id }}</h1>

  <div class="panel mb-3" id="statusPesanan" data-url="{{ route('pesanan.status', $order) }}" data-status="{{ $order->status }}" data-bayar="{{ $order->status_bayar }}">
    <div class="d-flex justify-content-between align-items-center mb-2">
      <span class="fw-semibold">Status pesanan</span>
      <span class="badge text-bg-{{ $s['warna'] }}">{{ $s['label'] }}</span>
    </div>

    @if ($batal)
      <div class="alert alert-danger mb-0">Pesanan ini ditolak oleh penjual. Kamu tidak perlu membayar apa pun, silakan pesan menu lain.</div>
    @else
      <div class="progress" role="progressbar" aria-label="Progres pesanan" aria-valuenow="{{ $s['progress'] }}" aria-valuemin="0" aria-valuemax="100">
        <div class="progress-bar" style="width:{{ $s['progress'] }}%"></div>
      </div>
      <div class="tahapan">
        @foreach (['menunggu' => 'Menunggu', 'diproses' => 'Diproses', 'siap' => 'Siap', 'selesai' => 'Selesai'] as $k => $teks)
          <span class="{{ \App\Models\Order::STATUS[$k]['progress'] <= $s['progress'] ? 'sudah' : '' }}">{{ $teks }}</span>
        @endforeach
      </div>
      @if ($order->status === 'siap')
        <div class="alert alert-warning mt-3 mb-0">Pesananmu sudah siap. Silakan ambil{{ $order->status_bayar === 'lunas' ? '' : ' dan selesaikan pembayaran' }} di tenant.</div>
      @endif
    @endif
  </div>

  @unless ($batal)
    <div class="panel mb-3" id="panelBayar">
      <div class="d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Pembayaran</span>
        <span class="badge text-bg-{{ $b['warna'] }}">{{ $b['label'] }}</span>
      </div>
      @if (!$qris && $order->status_bayar !== 'lunas')
        <p class="mt-2 mb-0 text-secondary">Bayar tunai {{ rupiah($order->total) }} saat mengambil pesanan di tenant.</p>
      @elseif ($qris && $order->status === 'menunggu')
        <p class="mt-2 mb-0 text-secondary">Kode QRIS muncul setelah penjual menerima pesananmu.</p>
      @elseif ($qris && $order->status_bayar === 'belum')
        <div class="text-center mt-3">
          <img class="gambar-qris" src="{{ asset('assets/img/qris.jpg') }}" alt="Kode QRIS pembayaran">
          <p class="mt-3 mb-1">Scan lalu bayar sebesar</p>
          <div class="h4">{{ rupiah($order->total) }}</div>
          <form method="post" action="{{ route('pesanan.bayar', $order) }}">
            @csrf
            <button class="btn btn-primary">Saya Sudah Bayar</button>
          </form>
        </div>
      @elseif ($order->status_bayar === 'menunggu')
        <p class="mt-2 mb-0 text-secondary">Penjual sedang mengecek pembayaranmu. Status di halaman ini berubah otomatis.</p>
      @else
        <p class="mt-2 mb-0 text-success"><i class="bi bi-check-circle-fill"></i> Pembayaran {{ rupiah($order->total) }} sudah diterima penjual.</p>
      @endif
    </div>
  @endunless

  <div class="panel mb-3">
    <div class="row">
      <div class="col-sm-6 mb-2"><div class="small text-secondary">Tenant</div>{{ $order->tenant->nama_tenant }}<br><small class="text-secondary">{{ $order->tenant->lokasi }}</small></div>
      <div class="col-sm-3 col-6"><div class="small text-secondary">Jam ambil</div>{{ $order->jamAmbil() }}</div>
      <div class="col-sm-3 col-6"><div class="small text-secondary">Bayar</div>{{ $qris ? 'QRIS' : 'Tunai' }}</div>
    </div>
  </div>

  <div class="tabel-panel">
    <table class="table">
      <thead><tr><th>Menu</th><th class="text-center">Jumlah</th><th class="text-end">Subtotal</th></tr></thead>
      <tbody>
        @foreach ($order->items as $i)
          <tr>
            <td>
              {{ $i->menu->nama_menu }}
              @if ($i->catatan)<div class="small text-secondary">Catatan: {{ $i->catatan }}</div>@endif
            </td>
            <td class="text-center">{{ $i->jumlah }}</td>
            <td class="text-end">{{ rupiah($i->subtotal) }}</td>
          </tr>
        @endforeach
        <tr><td colspan="2" class="fw-bold">Total</td><td class="text-end fw-bold">{{ rupiah($order->total) }}</td></tr>
      </tbody>
    </table>
  </div>
</div>
@endsection
