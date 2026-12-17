@extends('layouts.app')

@section('judul', 'Ubah ' . $menu->nama_menu)

@section('kepala')
  <x-kepala-halaman jenis="ubah" judul="Ubah Menu" :foto="$menu->fotoUrl()"
    :sub="$menu->nama_menu . ' · ' . $menu->kategori . ' · ' . rupiah($menu->harga)"
    :kembali="route('penjual.menu.index')" teks-kembali="Kelola Menu" />
@endsection

@section('konten')
<div class="container mt-4">
  <form id="formMenu" method="post" action="{{ route('penjual.menu.update', $menu) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('penjual.menu._form', ['tombol' => 'Simpan Perubahan'])
  </form>
</div>
@endsection
