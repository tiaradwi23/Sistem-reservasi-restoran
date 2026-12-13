@extends('layouts.app')
@section('title','Beranda')
@section('content')
<section class="hero">
  <div class="container">
    @include('partials.alerts')
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <span class="badge-soft badge-green mb-3">♧ Restoran Lesehan Keluarga • Indoor &amp; Outdoor</span>
        <h1>Selamat Datang di<br>Restoran Cipta Nuansa</h1>
        <p class="text-muted-cn fs-6 mt-3" style="max-width:34rem">Nikmati cita rasa khas Nusantara dalam suasana yang nyaman bersama keluarga dan sahabat. Lakukan reservasi meja secara online dengan mudah dan cepat.</p>
        <div class="d-flex flex-wrap gap-3 mt-4">
          <a href="{{ route('menus.index') }}" class="btn btn-outline-brown">⚔ Lihat Menu</a>
          <a href="{{ route('reservations.create') }}" class="btn btn-brown">▦ Reservasi Sekarang</a>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="hero-img">
          <img src="{{ asset('images/hero-pendopo.jpg') }}" alt="Foto area pendopo dan taman Restoran Cipta Nuansa">
          <span class="hero-chip left">✿ Pendopo Kayu &amp; Saung Taman</span>
          <span class="hero-chip right">◷ Buka 10:00 – 22:00 WIB</span>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
      <div>
        <div class="eyebrow">Pilihan Koki</div>
        <h2 class="mt-1">Menu Favorit</h2>
        <p class="text-muted-cn mb-0" style="max-width:32rem">Sajian autentik Nusantara yang diracik dari bahan segar pilihan untuk momen bersantap keluarga.</p>
      </div>
      <a href="{{ route('reservations.create') }}" class="fw-bold">Pesan Meja &amp; Menu →</a>
    </div>
    <div class="row g-4">
      @forelse ($featuredMenus as $menu)
        <div class="col-md-6 col-lg-4">@include('partials.menu-card')</div>
      @empty
        <div class="col-12"><div class="card-cn p-4 text-center text-muted-cn">Menu favorit belum tersedia.</div></div>
      @endforelse
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="text-center mb-4">
      <div class="eyebrow">Keunggulan Kami</div>
      <h2 class="mt-1">Mengapa Memilih Kami</h2>
      <p class="text-muted-cn mx-auto" style="max-width:42rem">Kami menghadirkan perpaduan rasa otentik, ruang bersantap yang asri, dan pelayanan tulus di setiap kunjungan Anda.</p>
    </div>
    <div class="row g-4">
      @foreach ([
        ['icon-peach','Makanan Berkualitas','Bahan segar pilihan dimasak langsung oleh chef berpengalaman.'],
        ['icon-green','Tempat Nyaman','Pilihan area lesehan keluarga, pendopo indoor, dan taman outdoor asri.'],
        ['icon-cream','Reservasi Mudah','Pesan meja secara online dengan konfirmasi cepat dan pantau statusnya.'],
        ['icon-blue','Pelayanan Ramah','Tim pramusaji sigap dan hangat menyambut seluruh keluarga Anda.'],
      ] as [$iconClass,$title,$desc])
      <div class="col-md-6 col-lg-3">
        <div class="feature-card">
          <div class="feature-icon {{ $iconClass }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="12" cy="12" r="8"/><path d="m8.5 12.5 2.5 2.5 4.5-5"/></svg></div>
          <h3 class="h6">{{ $title }}</h3><p class="text-muted-cn small mb-0">{{ $desc }}</p>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="eyebrow">Galeri Cipta Nuansa</div>
    <h2 class="mt-1">Suasana &amp; Kebersamaan</h2>
    <p class="text-muted-cn mb-4" style="max-width:34rem">Sekilas kehangatan area lesehan, dapur kami, dan kebahagiaan keluarga yang bersantap bersama.</p>
    <div class="gallery">
      <img src="{{ asset('images/galeri-pendopo.jpg') }}" alt="Foto pendopo utama">
      <img src="{{ asset('images/galeri-lesehan.jpg') }}" alt="Foto area makan lesehan">
      <img src="{{ asset('images/galeri-taman.jpg') }}" alt="Foto area makan taman">
    </div>
  </div>
</section>
@endsection
