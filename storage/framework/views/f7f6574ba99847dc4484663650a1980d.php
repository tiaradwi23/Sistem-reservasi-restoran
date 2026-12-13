<footer class="footer-cn">
  <div class="container">
    <?php if(($variant ?? 'full') === 'simple'): ?>
      <div class="d-flex flex-column flex-md-row justify-content-between gap-2 footer-bottom border-0 mt-0 pt-0">
        <span>Copyright © 2026 Restoran Cipta Nuansa. Seluruh hak cipta dilindungi.</span>
        <span>Jl. Raya Nuansa Asri No. 88, Bogor • (0251) 832-4567</span>
      </div>
    <?php else: ?>
    <div class="row g-4">
      <div class="col-lg-4">
        <div class="d-flex align-items-center gap-3 mb-3"><?php echo $__env->make('partials.logo', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><strong>Restoran Cipta Nuansa</strong></div>
        <p class="text-muted-cn">Restoran lesehan keluarga dengan cita rasa khas Nusantara, suasana asri, dan layanan reservasi meja online yang mudah.</p>
        <div class="d-flex gap-2">
          <a class="social-dot" href="#" aria-label="Instagram"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg></a>
          <a class="social-dot" href="#" aria-label="Facebook"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M15 3h-2a4 4 0 0 0-4 4v3H6v4h3v7h4v-7h3l1-4h-4V7a1 1 0 0 1 1-1h2z"/></svg></a>
          <a class="social-dot" href="#" aria-label="Pesan"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 12a8 8 0 0 1-8 8H4l2-3a8 8 0 1 1 15-5z"/></svg></a>
        </div>
      </div>
      <div class="col-lg-4">
        <h4>Informasi Kontak</h4>
        <ul class="list-unstyled">
          <li>⌖&nbsp; Jl. Raya Nuansa Asri No. 88, Bogor, Jawa Barat 16143</li>
          <li>☎&nbsp; (0251) 832-4567</li>
          <li>✉&nbsp; halo@ciptanuansa.id</li>
          <li>◷&nbsp; Setiap Hari • 10:00 – 22:00 WIB</li>
        </ul>
      </div>
      <div class="col-lg-4">
        <?php if(($variant ?? 'full') === 'links'): ?>
          <h4>Tautan Cepat</h4>
          <ul class="list-unstyled">
            <li><a href="<?php echo e(route('home')); ?>">Beranda</a></li>
            <li><a href="<?php echo e(route('menus.index')); ?>">Daftar Menu</a></li>
            <li><a href="<?php echo e(route('reservations.create')); ?>">Reservasi Meja</a></li>
            <li><a href="<?php echo e(route('admin.login')); ?>">Login Admin</a></li>
          </ul>
        <?php else: ?>
          <h4>Lokasi Kami</h4>
          <img class="map-img" src="<?php echo e(asset('images/peta-lokasi.svg')); ?>" alt="Peta ilustrasi lokasi Restoran Cipta Nuansa">
        <?php endif; ?>
      </div>
    </div>
    <div class="d-flex flex-column flex-md-row justify-content-between gap-2 footer-bottom">
      <span>Copyright © 2026 Restoran Cipta Nuansa. Seluruh hak cipta dilindungi.</span>
      <span>Sistem Informasi Profil &amp; Reservasi Restoran</span>
    </div>
    <?php endif; ?>
  </div>
</footer>
<?php /**PATH C:\laragon\www\cipta-nuansa-reservasi\resources\views/partials/footer.blade.php ENDPATH**/ ?>