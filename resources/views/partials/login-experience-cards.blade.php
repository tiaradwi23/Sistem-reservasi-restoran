<div class="d-flex justify-content-between mt-4 mb-3 small"><span>Sekilas Pengalaman Cipta Nuansa</span><span class="text-muted-cn">Kuliner &amp; Pelayanan</span></div>
<div class="mini-cards">
  @foreach ([
    ['label' => 'Hidangan Khas Nusantara', 'image' => 'images/menus/gurame-bakar-madu.jpg', 'alt' => 'Foto hidangan khas Nusantara'],
    ['label' => 'Minuman Segar Alami', 'image' => 'images/menus/es-cendol.jpg', 'alt' => 'Foto minuman segar alami'],
    ['label' => 'Dapur & Chef Handal', 'image' => 'images/suasana-1.jpg', 'alt' => 'Foto suasana dapur dan area restoran'],
    ['label' => 'Pelayanan Ramah', 'image' => 'images/galeri-lesehan.jpg', 'alt' => 'Foto area lesehan dengan pelayanan ramah'],
    ['label' => 'Kebersamaan Keluarga', 'image' => 'images/menus/paket-nasi-liwet-keluarga.jpg', 'alt' => 'Foto paket hidangan untuk kebersamaan keluarga'],
  ] as $card)
    <div class="mini-card">
      <img src="{{ asset($card['image']) }}" alt="{{ $card['alt'] }}" loading="lazy">
      <span>{{ $card['label'] }}</span>
    </div>
  @endforeach
</div>
