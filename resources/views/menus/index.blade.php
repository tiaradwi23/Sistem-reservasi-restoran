@extends('layouts.app')
@section('title','Daftar Menu')
@section('content')
<section class="hero text-center">
  <div class="container">
    <span class="badge-soft badge-green mb-3">⚔ Sajian Autentik Nusantara</span>
    <h1>Daftar Menu</h1>
    <p class="text-muted-cn mx-auto mt-3" style="max-width:42rem">Temukan berbagai pilihan makanan dan minuman favorit dengan cita rasa khas Nusantara.</p>
  </div>
</section>
<section class="section pt-4">
  <div class="container">
    <form method="GET" action="{{ route('menus.index') }}" class="card-cn p-3 p-md-4 mb-4">
      <div class="d-flex flex-column flex-lg-row gap-3 justify-content-between align-items-lg-center">
        <div class="d-flex flex-wrap gap-2">
          <a class="pill-filter {{ !request('category') ? 'active' : '' }}" href="{{ route('menus.index', array_filter(['search'=>request('search')])) }}">Semua</a>
          @foreach ($categories as $category)
            <a class="pill-filter {{ request('category') === $category->slug ? 'active' : '' }}" href="{{ route('menus.index', array_filter(['category'=>$category->slug,'search'=>request('search')])) }}">{{ $category->name }}</a>
          @endforeach
        </div>
        <div class="search-box" style="min-width:min(340px,100%)">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
          <input class="form-control" type="search" name="search" value="{{ request('search') }}" placeholder="Cari menu favorit Anda..." aria-label="Cari menu">
          @if (request('category'))<input type="hidden" name="category" value="{{ request('category') }}">@endif
        </div>
      </div>
    </form>

    <div class="row g-4">
      @forelse ($menus as $menu)
        <div class="col-sm-6 col-lg-3">@include('partials.menu-card')</div>
      @empty
        <div class="col-12"><div class="card-cn p-5 text-center"><h2 class="h5">Menu tidak ditemukan</h2><p class="text-muted-cn mb-0">Coba kata kunci atau kategori lain.</p></div></div>
      @endforelse
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="eyebrow">Pilihan Istimewa</div>
    <h2 class="mt-1">Rekomendasi Menu</h2>
    <p class="text-muted-cn mb-4" style="max-width:36rem">Hidangan paling diminati tamu kami untuk acara makan bersama keluarga di area pendopo maupun lesehan.</p>
    <div class="row g-4">
      @foreach ($recommendations as $menu)
      <div class="col-lg-6">
        <article class="card-cn overflow-hidden h-100">
          <div class="row g-0 h-100">
            <div class="col-md-5"><img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" class="w-100 h-100" style="object-fit:cover;min-height:240px"></div>
            <div class="col-md-7 p-4 d-flex flex-column">
              <div class="d-flex flex-wrap gap-2 mb-2">
                <span class="badge-soft {{ $menu->slug === 'paket-nasi-liwet-keluarga' ? 'badge-brown' : 'badge-darkgreen' }}">{{ $menu->slug === 'paket-nasi-liwet-keluarga' ? 'Best Seller' : 'Rekomendasi Koki' }}</span>
                <span class="badge-soft {{ $menu->category->badge_class }}">{{ $menu->category->name }}</span>
              </div>
              <h3>{{ $menu->slug === 'paket-nasi-liwet-keluarga' ? 'Paket Nasi Liwet Pendopo' : 'Gurame Bakar Madu Spesial' }}</h3>
              <p class="text-muted-cn flex-grow-1">{{ $menu->slug === 'paket-nasi-liwet-keluarga' ? 'Hidangan kebersamaan untuk 4–5 orang lengkap dengan nasi liwet teri medan, ayam goreng lengkuas, ikan asin jambal, tahu tempe bacem, dan sambal dadak segar.' : 'Ikan gurame segar ukuran jumbo dibakar perlahan di atas bara arang dengan olesan madu hutan, kecap manis pilihan, dan disajikan bersama sambal terasi serta lalapan.' }}</p>
              <div class="menu-price"><span class="fs-5">{{ $menu->formatted_price }}</span><span class="text-muted-cn small fw-normal">{{ $menu->slug === 'paket-nasi-liwet-keluarga' ? 'Porsi 4–5 Orang' : 'Porsi 2–3 Orang' }}</span></div>
            </div>
          </div>
        </article>
      </div>
      @endforeach
    </div>

    <div class="cta-brown mt-5 d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-4">
      <div>
        <h2 class="mb-2">Sudah Menentukan Menu Pilihan Anda?</h2>
        <p class="mb-0" style="max-width:36rem">Pesan meja lesehan, pendopo indoor, atau taman outdoor sekarang agar hidangan favorit Anda siap saat keluarga tiba.</p>
      </div>
      <a href="{{ route('reservations.create') }}" class="btn btn-white flex-shrink-0">▦ Reservasi Sekarang</a>
    </div>
  </div>
</section>
@endsection
@section('footer')@include('partials.footer', ['variant'=>'links'])@endsection
