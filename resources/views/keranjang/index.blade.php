@extends('layouts.app')

@section('judul', 'Keranjang')

@section('konten')
<div class="container mt-4">
  <h1 class="h4 mb-3">Keranjang</h1>

  @if (!$items)
    <div class="panel text-center">
      <p class="text-secondary">Keranjangmu masih kosong.</p>
      <a class="btn btn-primary" href="{{ route('beranda') }}">Lihat tenant</a>
    </div>
  @else
    <p class="text-secondary">Pesanan dari <b>{{ $tenant->nama_tenant }}</b></p>
    <div class="tabel-panel table-responsive mb-3" id="tabelKeranjang" data-url="{{ route('keranjang.ubah') }}">
      <table class="table align-middle">
        <thead>
          <tr><th>Menu</th><th class="d-none d-md-table-cell">Harga</th><th>Jumlah</th><th>Subtotal</th><th></th></tr>
        </thead>
        <tbody>
          @foreach ($items as $item)
            @php $m = $item['menu']; @endphp
            <tr>
              <td>
                <div class="d-flex align-items-center gap-2">
                  <img class="foto-kecil d-none d-sm-block" src="{{ $m->fotoUrl() }}" alt="">
                  <div class="flex-fill">
                    {{ $m->nama_menu }}
                    @unless ($m->tersedia)<small class="text-danger d-block">Sedang habis</small>@endunless
                    <input class="form-control form-control-sm input-catatan mt-1" maxlength="100" value="{{ $item['catatan'] }}" data-id="{{ $m->id }}" placeholder="Catatan (opsional)" aria-label="Catatan">
                  </div>
                </div>
              </td>
              <td class="d-none d-md-table-cell">{{ rupiah($m->harga) }}</td>
              <td><input class="form-control form-control-sm input-jumlah" type="number" min="1" max="20" value="{{ $item['jumlah'] }}" data-id="{{ $m->id }}" aria-label="Jumlah"></td>
              <td id="subtotal-{{ $m->id }}" class="text-nowrap">{{ rupiah($m->harga * $item['jumlah']) }}</td>
              <td><button class="btn btn-sm btn-light tombol-hapus" data-id="{{ $m->id }}" aria-label="Hapus"><i class="bi bi-trash"></i></button></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div class="d-flex justify-content-between align-items-center">
      <a class="btn btn-light" href="{{ route('tenant.show', $tenant) }}">Tambah menu lain</a>
      <div class="text-end">
        <div class="small text-secondary">Total</div>
        <div class="h5 total-keranjang">{{ rupiah($total) }}</div>
        <a class="btn btn-primary" href="{{ route('checkout.index') }}">Lanjut ke Checkout</a>
      </div>
    </div>
  @endif
</div>
@endsection
