<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login Admin — Restoran Cipta Nuansa</title>
  <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('css/app.css?v=20261213-3') }}">
</head>
<body>
<main class="login-wrap">
  <div class="container">
    <div class="row g-4 align-items-stretch">
      <div class="col-lg-7">
        <section class="login-left">
          <span class="badge-soft badge-green mb-3">♧ Suasana Lesehan Keluarga • Indoor &amp; Outdoor</span>
          <h1 class="display-6">Selamat Datang di<br>Restoran Cipta Nuansa</h1>
          <p class="text-muted-cn mt-3" style="max-width:36rem">Kelola profil restoran, menu, dan reservasi pelanggan dengan lebih mudah, cepat, dan efisien melalui Sistem Informasi Restoran Cipta Nuansa.</p>
          <div class="hero-img mt-4">
            <img src="{{ asset('images/hero-pendopo.jpg') }}" alt="Foto pendopo Restoran Cipta Nuansa" style="min-height:280px">
            <div class="position-absolute bottom-0 start-0 p-4 text-white">
              <div class="small text-uppercase" style="letter-spacing:.12em">Restoran Keluarga</div>
              <div class="fw-bold fs-5">Hangat, Asri &amp; Nyaman untuk Setiap Momen</div>
              <span class="badge-soft mt-2" style="background:#fff;color:var(--brown)">★ Lesehan &amp; Pendopo Kayu</span>
            </div>
          </div>
          <div class="d-flex justify-content-between mt-4 mb-3 small"><span>Sekilas Pengalaman Cipta Nuansa</span><span class="text-muted-cn">Kuliner &amp; Pelayanan</span></div>
          <div class="mini-cards">
            @foreach (['Hidangan Khas Nusantara','Minuman Segar Alami','Dapur & Chef Handal','Pelayanan Ramah','Kebersamaan Keluarga'] as $label)
              <div class="mini-card">{{ $label }}</div>
            @endforeach
          </div>
        </section>
      </div>
      <div class="col-lg-5 d-flex align-items-center">
        <section class="login-card w-100">
          <div class="gold-line"></div>
          <div class="text-center mb-4">
            <div class="d-flex justify-content-center mb-3">@include('partials.logo')</div>
            <div class="small" style="color:var(--green)">Restoran Cipta Nuansa</div>
            <h1 class="h2 mt-1">Login Admin</h1>
            <p class="text-muted-cn small">Silakan masuk untuk mengakses Dashboard Admin dan mengelola seluruh data restoran.</p>
          </div>
          @include('partials.alerts')
          <form method="POST" action="{{ route('admin.login.store') }}" novalidate>
            @csrf
            <div class="mb-3">
              <label class="form-label" for="email">Email</label>
              <input class="form-control @error('email') is-invalid @enderror" id="email" type="email" name="email" value="{{ old('email') }}" placeholder="admin@ciptanuansa.id" required autofocus>
              @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label" for="password">Password</label>
              <div class="input-group">
                <input class="form-control @error('password') is-invalid @enderror" id="password" type="password" name="password" placeholder="Masukkan kata sandi Anda" required>
                <button class="btn btn-outline-secondary" type="button" data-toggle-password="password" aria-label="Tampilkan password">👁</button>
              </div>
              @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="d-flex justify-content-between align-items-center mb-4">
              <div class="form-check"><input class="form-check-input" type="checkbox" id="remember" name="remember" value="1"><label class="form-check-label" for="remember">Ingat Saya</label></div>
              <span class="small fw-semibold" style="color:var(--brown)" title="Hubungi pengelola sistem untuk mengatur ulang password">Lupa Password?</span>
            </div>
            <button class="btn btn-brown w-100 py-3" type="submit">⇥ Masuk</button>
            <a href="{{ route('home') }}" class="btn btn-cream w-100 py-3 mt-3">← Kembali ke Website</a>
          </form>
        </section>
      </div>
    </div>
  </div>
</main>
<footer class="footer-cn py-4">
  <div class="container d-flex flex-column flex-lg-row justify-content-between gap-3 small text-muted-cn">
    <span>Copyright © 2026 Restoran Cipta Nuansa. Seluruh hak cipta dilindungi.</span>
    <span>⌖ Jl. Raya Nuansa Asri No. 88, Bogor &nbsp;•&nbsp; ☎ (0251) 832-4567</span>
    <span class="d-flex gap-2"><a class="social-dot" href="#" aria-label="Instagram">◎</a><a class="social-dot" href="#" aria-label="Facebook">f</a><a class="social-dot" href="#" aria-label="Pesan">◌</a></span>
  </div>
</footer>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/app.js?v=20261213-3') }}"></script>
</body>
</html>
