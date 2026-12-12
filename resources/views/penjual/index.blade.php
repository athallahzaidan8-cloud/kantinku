@extends('layouts.app')

@section('judul', 'Pesanan Masuk')

@section('konten')
<div class="container mt-4">
  @if (!$tenant)
    <div class="panel text-center text-secondary">Akun ini belum terhubung dengan tenant. Hubungi admin.</div>
  @else
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
      <div>
        <h1 class="h4 mb-0">{{ $tenant->nama_tenant }}</h1>
        <div class="text-secondary small">{{ $tenant->lokasi }}</div>
      </div>
      <form method="post" action="{{ route('penjual.status-tenant') }}" class="d-flex align-items-center gap-2">
        @csrf
        <span>Status: <b class="{{ $tenant->buka() ? 'text-success' : 'text-danger' }}">{{ $tenant->buka() ? 'Buka' : 'Tutup' }}</b></span>
        <button class="btn btn-outline-secondary btn-sm">{{ $tenant->buka() ? 'Tutup tenant' : 'Buka tenant' }}</button>
      </form>
    </div>

    <div class="row g-3 mb-4">
      <div class="col-6 col-md-3"><div class="panel"><div class="small text-secondary">Menunggu konfirmasi</div><div class="angka-besar">{{ $menunggu }}</div></div></div>
      <div class="col-6 col-md-3"><div class="panel"><div class="small text-secondary">Pesanan aktif</div><div class="angka-besar">{{ $pesanan->count() }}</div></div></div>
      <div class="col-6 col-md-3"><div class="panel"><div class="small text-secondary">Selesai hari ini</div><div class="angka-besar">{{ $rekap['jumlah'] }}</div></div></div>
      <div class="col-6 col-md-3"><div class="panel"><div class="small text-secondary">Pendapatan hari ini</div><div class="angka-besar">{{ rupiah($rekap['pendapatan']) }}</div></div></div>
    </div>

    <h2 class="h5 mb-3">Pesanan Masuk</h2>
    <div id="daftarPesananMasuk" data-jumlah="{{ $perlu_dicek }}" data-url="{{ route('penjual.cek') }}">
      @if ($pesanan->isEmpty())
        <div class="panel text-center text-secondary">Belum ada pesanan aktif.</div>
      @endif

      <div class="row g-3">
        @foreach ($pesanan as $o)
          @php $s = $o->infoStatus(); $b = $o->infoBayar(); @endphp
          <div class="col-md-6 col-lg-4">
            <div class="panel h-100 d-flex flex-column">
              <div class="d-flex justify-content-between mb-2">
                <span class="fw-semibold">#{{ $o->id }} &middot; ambil {{ $o->jamAmbil() }}</span>
                <span class="badge text-bg-{{ $s['warna'] }} align-self-start">{{ $s['label'] }}</span>
              </div>
              <div class="small text-secondary mb-2">{{ $o->user->nama }} &middot; {{ $o->user->no_hp }}</div>
              <ul class="list-unstyled mb-2">
                @foreach ($o->items as $i)
                  <li>{{ $i->jumlah }}x {{ $i->menu->nama_menu }}
                    @if ($i->catatan)<div class="small text-secondary">Catatan: {{ $i->catatan }}</div>@endif
                  </li>
                @endforeach
              </ul>
              <div class="mt-auto">
                <div class="mb-2 d-flex justify-content-between align-items-center">
                  <span><span class="harga">{{ rupiah($o->total) }}</span> <span class="small text-secondary">({{ $o->qris() ? 'QRIS' : 'Tunai' }})</span></span>
                  <span class="badge text-bg-{{ $b['warna'] }}">{{ $b['label'] }}</span>
                </div>

                {{-- Pengecekan pembayaran QRIS --}}
                @if ($o->qris() && $o->status !== 'menunggu' && $o->status_bayar !== 'lunas')
                  <div class="small mb-1">{{ $o->status_bayar === 'menunggu' ? 'Pembeli sudah bayar. Cek QRIS-mu:' : 'Pembeli belum menandai sudah bayar.' }}</div>
                  <div class="d-flex gap-2 mb-2">
                    @foreach ($o->status_bayar === 'menunggu' ? ['diterima' => 'Pembayaran Diterima', 'belum' => 'Belum Masuk'] : ['diterima' => 'Pembayaran Diterima'] as $hasil => $teks)
                      <form method="post" action="{{ route('penjual.pesanan.pembayaran', $o) }}" class="flex-fill">
                        @csrf
                        <input type="hidden" name="hasil" value="{{ $hasil }}">
                        <button class="btn w-100 {{ $hasil === 'diterima' ? 'btn-success' : 'btn-outline-secondary' }}">{{ $teks }}</button>
                      </form>
                    @endforeach
                  </div>
                @endif

                {{-- Tombol perubahan status pesanan --}}
                <div class="d-flex gap-2">
                  @foreach (\App\Models\Order::ALUR_STATUS[$o->status] as $tujuan)
                    @continue($tujuan === 'selesai' && $o->qris() && $o->status_bayar !== 'lunas')
                    <form method="post" action="{{ route('penjual.pesanan.status', $o) }}" class="flex-fill" @if ($tujuan === 'dibatalkan') data-konfirmasi="Tolak pesanan ini?" @endif>
                      @csrf
                      <input type="hidden" name="status" value="{{ $tujuan }}">
                      <button class="btn w-100 {{ $tujuan === 'dibatalkan' ? 'btn-outline-secondary' : 'btn-primary' }}">
                        {{ ['diproses' => 'Terima', 'dibatalkan' => 'Tolak', 'siap' => 'Tandai Siap Diambil', 'selesai' => 'Selesaikan'][$tujuan] }}
                      </button>
                    </form>
                  @endforeach
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  @endif
</div>
@endsection
