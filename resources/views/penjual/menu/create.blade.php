@extends('layouts.app')

@section('judul', 'Tambah Menu')

@section('kepala')
  <x-kepala-halaman jenis="tambah" judul="Tambah Menu" ikon="plus-lg"
    :sub="'Menu baru untuk ' . $tenant->nama_tenant"
    :kembali="route('penjual.menu.index')" teks-kembali="Kelola Menu" />
@endsection

@section('konten')
<div class="container mt-4">
  <form id="formMenu" method="post" action="{{ route('penjual.menu.store') }}" enctype="multipart/form-data">
    @csrf
    @include('penjual.menu._form', ['tombol' => 'Tambah Menu'])
  </form>
</div>
@endsection
