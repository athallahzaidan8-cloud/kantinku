{{-- Isi form menu, dipakai di halaman Tambah Menu dan Ubah Menu --}}
@php
  // Setelah validasi gagal, centang mengikuti isian terakhir
  $tersedia = session()->hasOldInput() ? (bool) old('tersedia') : $menu->tersedia;
@endphp
<div class="row g-4">
  <div class="col-lg-8">
    <div class="panel">
      <div class="mb-3">
        <label class="form-label" for="nama_menu">Nama menu</label>
        <input class="form-control @error('nama_menu') is-invalid @enderror" id="nama_menu" name="nama_menu" maxlength="100" required value="{{ old('nama_menu', $menu->nama_menu) }}">
        @error('nama_menu')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="row">
        <div class="col-sm-6 mb-3">
          <label class="form-label" for="kategori">Kategori</label>
          <select class="form-select @error('kategori') is-invalid @enderror" id="kategori" name="kategori" required>
            @foreach ($kategori as $k)
              <option @selected(old('kategori', $menu->kategori) === $k)>{{ $k }}</option>
            @endforeach
          </select>
          @error('kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-sm-6 mb-3">
          <label class="form-label" for="harga">Harga (Rp)</label>
          <input class="form-control @error('harga') is-invalid @enderror" type="number" id="harga" name="harga" min="500" step="500" required value="{{ old('harga', $menu->harga) }}">
          @error('harga')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label" for="foto">{{ $menu->exists ? 'Ganti foto' : 'Foto' }} (JPG, PNG, atau WEBP, maks. 2 MB)</label>
        <input class="form-control @error('foto') is-invalid @enderror" type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp">
        @error('foto')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="form-check mb-4">
        <input class="form-check-input" type="checkbox" id="tersedia" name="tersedia" value="1" @checked($tersedia)>
        <label class="form-check-label" for="tersedia">Tersedia untuk dipesan</label>
      </div>
      <div class="d-flex gap-2">
        <button class="btn btn-primary">{{ $tombol }}</button>
        <a class="btn btn-light" href="{{ route('penjual.menu.index') }}">Batal</a>
      </div>
    </div>
  </div>

  {{-- Pratinjau kartu menu, diperbarui dengan jQuery saat form diisi --}}
  <div class="col-lg-4">
    <h2 class="h6 mb-2">Tampilan di halaman pembeli</h2>
    <div class="kartu h-auto" id="pratinjauMenu">
      <img src="{{ $menu->fotoUrl() }}" alt="">
      <div class="isi">
        <div class="small text-secondary" data-isi="kategori"></div>
        <div class="h6 mb-2" data-isi="nama"></div>
        <div class="harga" data-isi="harga"></div>
      </div>
    </div>
  </div>
</div>
