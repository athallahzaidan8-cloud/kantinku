{{-- Satu baris pesanan di halaman Pesanan Saya --}}
@php $s = $o->infoStatus(); @endphp
<a class="panel d-flex justify-content-between align-items-center gap-3 mb-2 text-decoration-none text-body" href="{{ route('pesanan.show', $o) }}">
  <div>
    <div class="fw-semibold">{{ $o->tenant->nama_tenant }}</div>
    <div class="small text-secondary">
      {{ $o->created_at->format('d/m/Y') }} &middot; ambil {{ $o->jamAmbil() }} &middot; {{ (int) $o->jumlah_item }} item
    </div>
  </div>
  <div class="text-end">
    <div class="harga">{{ rupiah($o->total) }}</div>
    <span class="badge text-bg-{{ $s['warna'] }}">{{ $s['label'] }}</span>
  </div>
</a>
