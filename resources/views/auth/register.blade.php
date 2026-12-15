<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Registrasi Pelanggan — Restoran Cipta Nuansa</title>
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
          <p class="text-muted-cn mt-3" style="max-width:36rem">Buat akun pelanggan untuk melanjutkan reservasi meja dan menikmati pengalaman bersantap yang hangat bersama keluarga.</p>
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
            <h1 class="h2 mt-1">Registrasi Pelanggan</h1>
            <p class="text-muted-cn small">Lengkapi data berikut untuk membuat akun dan melanjutkan reservasi.</p>
          </div>
          @include('partials.alerts')
          <form method="POST" action="{{ route('register.store') }}" novalidate>
            @csrf
            <div class="mb-3">
              <label class="form-label" for="name">Nama Lengkap</label>
              <input class="form-control @error('name') is-invalid @enderror" id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Ratna Sari" autocomplete="name" required autofocus>
              @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label" for="email">Email</label>
              <input class="form-control @error('email') is-invalid @enderror" id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.id" autocomplete="email" required>
              @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label" for="phone">Nomor Telepon</label>
              <input class="form-control @error('phone') is-invalid @enderror" id="phone" type="tel" name="phone" value="{{ old('phone') }}" placeholder="0812-xxxx-xxxx" autocomplete="tel" required>
              @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label" for="password">Password</label>
              <div class="input-group">
                <input class="form-control @error('password') is-invalid @enderror" id="password" type="password" name="password" placeholder="Minimal 8 karakter" autocomplete="new-password" required>
                <button class="btn btn-outline-secondary" type="button" data-toggle-password="password" aria-label="Tampilkan password">👁</button>
              </div>
              @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
              <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
              <div class="input-group">
                <input class="form-control @error('password_confirmation') is-invalid @enderror" id="password_confirmation" type="password" name="password_confirmation" placeholder="Ulangi kata sandi Anda" autocomplete="new-password" required>
                <button class="btn btn-outline-secondary" type="button" data-toggle-password="password_confirmation" aria-label="Tampilkan konfirmasi password">👁</button>
              </div>
              @error('password_confirmation')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button class="btn btn-brown w-100 py-3" type="submit">⇥ Buat Akun</button>
            <p class="text-center small text-muted-cn mt-4 mb-0">
              Sudah memiliki akun?
              <a href="{{ route('login') }}" class="fw-bold text-decoration-none" style="color:var(--brown)">Login di sini</a>
            </p>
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
