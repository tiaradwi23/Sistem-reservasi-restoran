<article class="menu-card">
  <div class="menu-img">
    <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" loading="lazy">
    @if ($menu->badge_label)
      <span class="badge-soft corner-badge {{ $menu->badge === 'best_seller' ? 'badge-brown' : 'badge-darkgreen' }}">{{ $menu->badge_label }}</span>
    @endif
    @if ($menu->status !== 'tersedia')
      <span class="badge-soft badge-pink position-absolute top-0 end-0 m-3">Habis</span>
    @endif
  </div>
  <div class="menu-body">
    <div><span class="badge-soft {{ $menu->category->badge_class }}">{{ $menu->category->name === 'Paket Keluarga' && request()->routeIs('home') ? 'Paket' : $menu->category->name }}</span></div>
    <h3>{{ $menu->name }}</h3>
    <p>{{ $menu->description }}</p>
    <div class="menu-price"><span>{{ $menu->formatted_price }}</span><span class="star" aria-hidden="true">★</span></div>
  </div>
</article>
