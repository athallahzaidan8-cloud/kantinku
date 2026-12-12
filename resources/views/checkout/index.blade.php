@extends('layouts.app')

@section('judul', 'Checkout')

@section('konten')
<div class="container mt-4">
  <h1 class="h4 mb-3">Checkout</h1>

  @foreach (array_unique(array_merge($masalah, $errors->all())) as $galat)
    <div class="alert alert-danger py-2">{{ $galat }}</div>
  @endforeach

  <div class="row g-3">
    <div class="col-lg-7">
      <div class="tabel-panel">
        <table class="table">
          <thead><tr><th>Menu</th><th class="text-center">Jumlah</th><th class="text-end">Subtotal</th></tr></thead>
          <tbody>
            @foreach ($items as $item)
              <tr>
                <td>
                  {{ $item['menu']->nama_menu }}
                  @if ($item['catatan'] !== '')<div class="small text-secondary">Catatan: {{ $item['catatan'] }}</div>@endif
                </td>
                <td class="text-center">{{ $item['jumlah'] }}</td>
                <td class="text-end">{{ rupiah($item['subtotal']) }}</td>
              </tr>
            @endforeach
            <tr><td colspan="2" class="fw-bold">Total</td><td class="text-end fw-bold">{{ rupiah($total) }}</td></tr>
          </tbody>
        </table>
      </div>
    </div>

    <div class="col-lg-5">
      <form method="post" action="{{ route('checkout.store') }}" class="panel">
        @csrf
        <p class="mb-3">Ambil di <b>{{ $tenant->nama_tenant ?? '' }}</b>, {{ $tenant->lokasi ?? '' }}</p>
        <div class="mb-3">
          <label class="form-label" for="jam_ambil">Jam pengambilan (hari ini)</label>
          <select class="form-select" id="jam_ambil" name="jam_ambil" required>
            <option value="">Pilih jam</option>
            @foreach ($slot as $s)
              <option value="{{ $s }}" @selected(old('jam_ambil') === $s)>{{ $s }}</option>
            @endforeach
          </select>
        </div>
        <div class="mb-3">
          <div class="form-label">Metode bayar di tenant</div>
          <div class="form-check">
            <input class="form-check-input" type="radio" name="metode_bayar" id="bayarTunai" value="tunai" @checked(old('metode_bayar') !== 'qris')>
            <label class="form-check-label" for="bayarTunai">Tunai</label>
          </div>
          <div class="form-check">
            <input class="form-check-input" type="radio" name="metode_bayar" id="bayarQris" value="qris" @checked(old('metode_bayar') === 'qris')>
            <label class="form-check-label" for="bayarQris">QRIS milik penjual</label>
          </div>
        </div>
        <button class="btn btn-primary w-100" @disabled(!$tenant || !$tenant->buka() || !$slot)>Kirim Pesanan</button>
        <a class="btn btn-light w-100 mt-2" href="{{ route('keranjang.index') }}">Kembali ke keranjang</a>
      </form>
    </div>
  </div>
</div>
@endsection
