{{-- Halaman ini sengaja tidak memakai layout, supaya tetap tampil walaupun database sedang bermasalah --}}
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Terjadi Kesalahan - KantinKu</title>
  <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>
  <main style="padding-top:0">
    <div class="container mt-5">
      <div class="panel text-center mx-auto" style="max-width:480px">
        <a class="logo text-decoration-none" href="{{ url('/') }}">KantinKu</a>
        <h1 class="h4 mt-3">Terjadi kesalahan di server</h1>
        <p class="text-secondary">Coba lagi beberapa saat lagi. Kalau masih terjadi, hubungi admin KantinKu.</p>
        <a class="btn btn-primary" href="{{ url('/') }}">Ke beranda</a>
      </div>
    </div>
  </main>
</body>
</html>
