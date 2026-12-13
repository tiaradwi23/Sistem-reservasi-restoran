<article class="menu-card">
  <div class="menu-img">
    <img src="<?php echo e($menu->image_url); ?>" alt="<?php echo e($menu->name); ?>" loading="lazy">
    <?php if($menu->badge_label): ?>
      <span class="badge-soft corner-badge <?php echo e($menu->badge === 'best_seller' ? 'badge-brown' : 'badge-darkgreen'); ?>"><?php echo e($menu->badge_label); ?></span>
    <?php endif; ?>
    <?php if($menu->status !== 'tersedia'): ?>
      <span class="badge-soft badge-pink position-absolute top-0 end-0 m-3">Habis</span>
    <?php endif; ?>
  </div>
  <div class="menu-body">
    <div><span class="badge-soft <?php echo e($menu->category->badge_class); ?>"><?php echo e($menu->category->name === 'Paket Keluarga' && request()->routeIs('home') ? 'Paket' : $menu->category->name); ?></span></div>
    <h3><?php echo e($menu->name); ?></h3>
    <p><?php echo e($menu->description); ?></p>
    <div class="menu-price"><span><?php echo e($menu->formatted_price); ?></span><span class="star" aria-hidden="true">★</span></div>
  </div>
</article>
<?php /**PATH C:\laragon\www\cipta-nuansa-reservasi\resources\views/partials/menu-card.blade.php ENDPATH**/ ?>