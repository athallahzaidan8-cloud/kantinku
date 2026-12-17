// Script KantinKu (jQuery): keranjang tanpa muat ulang halaman, filter menu,
// status pesanan langsung, notifikasi, dan tabel DataTables.
$(function () {
  // Token CSRF Laravel ikut dikirim di setiap permintaan AJAX
  $.ajaxSetup({
    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
  });

  function tampilToast(teks) {
    const el = $('#toastInfo');
    el.find('.toast-body').text(teks);
    bootstrap.Toast.getOrCreateInstance(el[0]).show();
  }

  function perbaruiJumlah(jumlah) {
    $('.jumlah-keranjang').text(jumlah > 0 ? jumlah : '');
  }

  // Mengamankan teks sebelum dimasukkan ke HTML (termasuk tanda kutip di atribut)
  function escHtml(teks) {
    return String(teks ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  }

  // ---------- Navbar transparan berubah berwarna setelah halaman digulir ----------
  const nav = $('.nav-kantin');
  if (nav.length) {
    const cekGulir = () => nav.toggleClass('tergulir', $(window).scrollTop() > 8 || nav.find('.navbar-collapse.show').length > 0);
    cekGulir();
    $(window).on('scroll', cekGulir);
    nav.on('shown.bs.collapse hidden.bs.collapse', cekGulir);
  }

  // ---------- Tombol "Tambah" di halaman menu tenant (AJAX) ----------
  const daftarMenu = $('#daftarMenu');

  function tambahKeKeranjang(tombol, ganti) {
    $.post(daftarMenu.data('url-keranjang'), { aksi: 'tambah', menu_id: tombol.data('id'), ganti: ganti ? 1 : 0 })
      .done(function (hasil) {
        // Belum login: diarahkan ke halaman login
        if (hasil.perlu_login) {
          location.href = daftarMenu.data('url-login');
          return;
        }
        if (hasil.tenant_beda) {
          const setuju = confirm(`Keranjangmu berisi menu dari ${hasil.tenant_lama}. Satu pesanan hanya untuk satu tenant. Kosongkan keranjang dan ganti dengan menu ini?`);
          if (setuju) tambahKeKeranjang(tombol, true);
          else tombol.prop('disabled', false);
          return;
        }
        tampilToast(hasil.pesan);
        if (hasil.ok) perbaruiJumlah(hasil.jumlah);
        tombol.prop('disabled', false);
      })
      .fail(function (xhr) {
        tampilToast((xhr.responseJSON && xhr.responseJSON.pesan) || 'Gagal menambah menu, coba lagi.');
        tombol.prop('disabled', false);
      });
  }

  daftarMenu.on('click', '.tombol-tambah', function () {
    const tombol = $(this).prop('disabled', true);
    tambahKeKeranjang(tombol, false);
  });

  // ---------- Pencarian dan filter kategori di halaman menu tenant ----------
  const cariMenu = $('#cariMenu');
  if (cariMenu.length) {
    const saring = function () {
      const kata = cariMenu.val().trim().toLowerCase();
      const kategori = $('#filterKategori').val();
      let tampil = 0;
      $('.item-menu').each(function () {
        const item = $(this);
        const cocok = String(item.data('nama')).includes(kata) && (!kategori || item.data('kategori') === kategori);
        item.toggleClass('d-none', !cocok);
        if (cocok) tampil += 1;
      });
      $('#menuKosong').toggleClass('d-none', tampil > 0);
    };
    cariMenu.on('input', saring);
    $('#filterKategori').on('change', saring);
  }

  // ---------- Ubah jumlah, catatan, dan hapus item di halaman keranjang (AJAX) ----------
  const tabelKeranjang = $('#tabelKeranjang');
  if (tabelKeranjang.length) {
    const urlKeranjang = tabelKeranjang.data('url');

    tabelKeranjang.on('change', '.input-jumlah', function () {
      const input = $(this);
      $.post(urlKeranjang, { aksi: 'ubah', menu_id: input.data('id'), jumlah: input.val() }, function (hasil) {
        if (!hasil.ok) return tampilToast(hasil.pesan);
        input.val(hasil.item_jumlah);
        $(`#subtotal-${input.data('id')}`).text(hasil.subtotal);
        $('.total-keranjang').text(hasil.total);
        perbaruiJumlah(hasil.jumlah);
      });
    });

    tabelKeranjang.on('change', '.input-catatan', function () {
      $.post(urlKeranjang, { aksi: 'catatan', menu_id: $(this).data('id'), catatan: $(this).val() });
    });

    tabelKeranjang.on('click', '.tombol-hapus', function () {
      $.post(urlKeranjang, { aksi: 'hapus', menu_id: $(this).data('id') }, function () {
        location.reload();
      });
    });
  }

  // ---------- Status pesanan diperbarui otomatis tanpa muat ulang ----------
  const kotakStatus = $('#statusPesanan');
  if (kotakStatus.length && !['selesai', 'dibatalkan'].includes(kotakStatus.data('status'))) {
    const pantau = setInterval(function () {
      $.getJSON(kotakStatus.data('url'), function (data) {
        if (data.status && (data.status !== kotakStatus.data('status') || data.bayar !== kotakStatus.data('bayar'))) {
          clearInterval(pantau);
          location.reload();
        }
      });
    }, 5000);
  }

  // ---------- Dashboard penjual: muat ulang saat ada pesanan baru ----------
  const daftarMasuk = $('#daftarPesananMasuk');
  if (daftarMasuk.length) {
    setInterval(function () {
      $.getJSON(daftarMasuk.data('url'), function (data) {
        if (data.jumlah > Number(daftarMasuk.data('jumlah'))) location.reload();
      });
    }, 8000);
  }

  // ---------- Modal tambah/ubah: isi form dari data pada tombol ----------
  $(document).on('click', '[data-isi-form]', function () {
    const tombol = $(this);
    const form = $(tombol.data('isi-form'));
    const data = tombol.data('nilai') || {};

    form[0].reset();
    form.attr('action', tombol.data('action'));
    form.find('input[name="_method"]').val(tombol.data('method') || 'POST');
    form.find('[name]').each(function () {
      const el = $(this);
      const nama = el.attr('name');
      if (nama === '_token' || nama === '_method' || el.attr('type') === 'file' || !(nama in data)) return;
      if (el.attr('type') === 'checkbox') el.prop('checked', Boolean(Number(data[nama])));
      else el.val(data[nama]);
    });
    form.closest('.modal').find('.modal-title').text(tombol.data('judul'));
  });

  // ---------- Foto menu diperkecil dulu di browser supaya ringan disimpan ----------
  $('input[name="foto"]').on('change', async function () {
    const input = this;
    const file = input.files[0];
    if (!file || !file.type.startsWith('image/')) return;
    let gambar;
    try {
      gambar = await createImageBitmap(file);
    } catch {
      return; // bukan gambar yang valid, biar diperiksa server
    }
    const skala = Math.min(1, 900 / Math.max(gambar.width, gambar.height));
    const kanvas = document.createElement('canvas');
    kanvas.width = Math.round(gambar.width * skala);
    kanvas.height = Math.round(gambar.height * skala);
    kanvas.getContext('2d').drawImage(gambar, 0, 0, kanvas.width, kanvas.height);
    const blob = await new Promise((selesai) => kanvas.toBlob(selesai, 'image/jpeg', 0.82));
    const wadah = new DataTransfer();
    wadah.items.add(new File([blob], 'foto.jpg', { type: 'image/jpeg' }));
    input.files = wadah.files;
  });

  // ---------- Notifikasi pembeli: lonceng di navbar, toast, dan notifikasi browser ----------
  const tombolNotif = $('#tombolNotif');
  if (tombolNotif.length) {
    const adaNotifBrowser = 'Notification' in window && window.isSecureContext;
    const bacaTerakhir = () => {
      try { return sessionStorage.getItem('notifTerakhir'); } catch { return null; }
    };
    const simpanTerakhir = (id) => {
      try { sessionStorage.setItem('notifTerakhir', id); } catch { /* cukup untuk halaman ini */ }
    };
    let terakhir = bacaTerakhir();

    const tampilkan = function (data) {
      $('#jumlahNotif').text(data.belum > 0 ? data.belum : '');
      const daftar = $('#daftarNotif').empty();
      if (!data.item.length) {
        daftar.append($('<div class="px-3 py-3 text-secondary small">').text('Belum ada notifikasi.'));
      }
      $.each(data.item, function (_, n) {
        daftar.append($('<a class="dropdown-item">').toggleClass('baru', !n.dibaca).attr('href', n.url).text(n.pesan));
      });
    };

    const umumkan = function (n) {
      const toast = $('#toastNotif').attr('href', n.url);
      toast.find('.toast-body').text(n.pesan);
      bootstrap.Toast.getOrCreateInstance(toast[0]).show();
      if (adaNotifBrowser && Notification.permission === 'granted') {
        const notif = new Notification('KantinKu', { body: n.pesan, icon: $('link[rel="icon"]').attr('href') });
        notif.onclick = () => { window.focus(); location.href = n.url; };
      }
    };

    const ambilNotif = function () {
      $.getJSON(tombolNotif.data('url'), function (data) {
        tampilkan(data);
        const palingBaru = data.item.length ? Number(data.item[0].id) : 0;
        if (terakhir === null) {
          terakhir = palingBaru; // saat pertama dibuka, notifikasi lama tidak ditampilkan ulang
        } else {
          data.item.filter((n) => Number(n.id) > Number(terakhir)).reverse().forEach(umumkan);
          terakhir = Math.max(Number(terakhir), palingBaru);
        }
        simpanTerakhir(terakhir);
      });
    };

    // Saat dropdown dibuka, semua notifikasi ditandai sudah dibaca
    tombolNotif.on('shown.bs.dropdown', function () {
      $.post(tombolNotif.data('url-dibaca'), function (data) {
        $('#jumlahNotif').text(data.belum || '');
      });
    });

    if (adaNotifBrowser && Notification.permission === 'default') {
      $('#izinNotif').removeClass('d-none').on('click', async function () {
        await Notification.requestPermission();
        $(this).addClass('d-none');
      });
    }

    ambilNotif();
    setInterval(ambilNotif, 5000);
  }

  // ---------- Pratinjau kartu di halaman Tambah Menu dan Ubah Menu ----------
  const pratinjau = $('#pratinjauMenu');
  if (pratinjau.length) {
    const perbaruiPratinjau = function () {
      pratinjau.find('[data-isi="nama"]').text($('#nama_menu').val() || 'Nama menu');
      pratinjau.find('[data-isi="kategori"]').text($('#kategori').val());
      pratinjau.find('[data-isi="harga"]').text('Rp' + Number($('#harga').val() || 0).toLocaleString('id-ID'));
      pratinjau.toggleClass('habis', !$('#tersedia').prop('checked'));
    };
    $('#formMenu').on('input change', perbaruiPratinjau);
    perbaruiPratinjau();

    const gambar = pratinjau.find('img');
    const fotoAwal = gambar.attr('src');
    $('#foto').on('change', function () {
      const file = this.files[0];
      gambar.attr('src', file ? URL.createObjectURL(file) : fotoAwal);
    });
  }

  // ---------- Konfirmasi sebelum aksi penting ----------
  $(document).on('submit', 'form[data-konfirmasi]', function (ev) {
    if (!confirm($(this).data('konfirmasi'))) ev.preventDefault();
  });

  // ---------- Validasi form Bootstrap ----------
  $('form.perlu-validasi').on('submit', function (ev) {
    if (!this.checkValidity()) {
      ev.preventDefault();
      ev.stopPropagation();
    }
    $(this).addClass('was-validated');
  });

  // ---------- DataTables (plugin jQuery) ----------
  if ($.fn.DataTable) {
    const bahasa = {
      search: 'Cari:',
      lengthMenu: 'Tampilkan _MENU_ data',
      info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
      infoEmpty: 'Tidak ada data',
      infoFiltered: '(disaring dari _MAX_ data)',
      zeroRecords: 'Data tidak ditemukan.',
      emptyTable: 'Belum ada data.',
      loadingRecords: 'Memuat data...',
      paginate: { first: '«', last: '»', next: '›', previous: '‹' },
    };

    // Tabel biasa yang datanya sudah ada di HTML
    $('table.tabel-data').each(function () {
      const tabel = $(this);
      const urut = String(tabel.data('urut') || '0,asc').split(',');
      tabel.DataTable({
        language: { ...bahasa, emptyTable: tabel.data('kosong') || bahasa.emptyTable },
        order: [[Number(urut[0]), urut[1]]],
        pageLength: 10,
        lengthMenu: [5, 10, 25, 50],
        columnDefs: [{ targets: 'no-sort', orderable: false, searchable: false }],
      });
    });

    // Tabel Data Pengguna: data diambil dalam bentuk JSON lewat AJAX
    const tabelPengguna = $('#tabelPengguna');
    if (tabelPengguna.length) {
      const tabel = tabelPengguna.DataTable({
        ajax: tabelPengguna.data('url'),
        language: bahasa,
        order: [[0, 'asc']],
        pageLength: 10,
        lengthMenu: [5, 10, 25, 50],
        columns: [
          { data: 'nama', render: $.fn.dataTable.render.text() },
          { data: 'email', render: $.fn.dataTable.render.text() },
          { data: 'no_hp', type: 'string', className: 'text-start', render: $.fn.dataTable.render.text() },
          { data: 'peran' },
          {
            data: null,
            orderable: false,
            searchable: false,
            className: 'text-end text-nowrap',
            render: function (p) {
              const nilai = escHtml(JSON.stringify({ nama: p.nama, email: p.email, no_hp: p.no_hp, role: p.role }));
              let html = `<button class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#modalPengguna" data-isi-form="#formPengguna"
                data-judul="Ubah Pengguna" data-action="${escHtml(p.url_ubah)}" data-method="PUT" data-nilai="${nilai}">Ubah</button>`;
              if (!p.saya) {
                html += ` <button class="btn btn-sm btn-light text-danger tombol-hapus-pengguna" data-url="${escHtml(p.url_hapus)}" data-nama="${escHtml(p.nama)}">Hapus</button>`;
              }
              return html;
            },
          },
        ],
      });

      // Filter peran memakai pencarian per kolom
      $('#filterPeran').on('change', function () {
        const peran = $(this).val();
        tabel.column(3).search(peran ? `^${peran}$` : '', { regex: true, smart: false }).draw();
      });

      tabelPengguna.on('click', '.tombol-hapus-pengguna', function () {
        if (!confirm(`Hapus pengguna ${$(this).data('nama')}?`)) return;
        $('#formHapusPengguna').attr('action', $(this).data('url')).trigger('submit');
      });
    }
  }
});
