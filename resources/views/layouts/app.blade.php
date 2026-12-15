<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title','Restoran Cipta Nuansa') — Sistem Informasi Profil dan Reservasi Restoran Cipta Nuansa</title>
  <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('css/app.css?v=20261213-3') }}">
</head>
<body>
<header class="navbar-cn sticky-top">
  <div class="container">
    <nav class="navbar navbar-expand-lg p-0" aria-label="Navigasi utama">
      <a class="navbar-brand d-flex align-items-center gap-3" href="{{ route('home') }}">
        @include('partials.logo')
        <span><span class="brand-name d-block">Restoran Cipta Nuansa</span><span class="brand-sub d-block">Lesehan Keluarga Nusantara</span></span>
      </a>
      <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navPublik" aria-controls="navPublik" aria-expanded="false" aria-label="Buka navigasi"><span class="navbar-toggler-icon"></span></button>
      <div class="collapse navbar-collapse" id="navPublik">
        <div class="navbar-nav mx-auto align-items-lg-center">
          <a class="nav-link-cn {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
          <a class="nav-link-cn {{ request()->routeIs('menus.index') ? 'active' : '' }}" href="{{ route('menus.index') }}">Menu</a>
          <a class="nav-link-cn {{ request()->routeIs('reservations.create') || request()->routeIs('reservations.store') ? 'active' : '' }}" href="{{ route('reservations.create') }}">Reservasi</a>
          <a class="nav-link-cn {{ request()->routeIs('reservations.status') ? 'active' : '' }}" href="{{ route('reservations.status') }}">Status Reservasi</a>
        </div>
        @auth
          @if (auth()->user()->isAdmin())
            <a class="btn btn-outline-brown rounded-pill px-4 py-2" href="{{ route('admin.dashboard') }}">♟ Dashboard Admin</a>
          @else
            <form method="POST" action="{{ route('logout') }}" class="m-0">
              @csrf
              <button class="btn btn-outline-brown rounded-pill px-4 py-2" type="submit">♟ Keluar</button>
            </form>
          @endif
        @else
          <a class="btn btn-outline-brown rounded-pill px-4 py-2" href="{{ route('admin.login') }}">♟ Login Admin</a>
        @endauth
      </div>
    </nav>
  </div>
</header>
<main>@yield('content')</main>
@yield('footer', View::make('partials.footer'))
@include('partials.confirm-modal')
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/app.js?v=20261213-3') }}"></script>
</body>
</html>
