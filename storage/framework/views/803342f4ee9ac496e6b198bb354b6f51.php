<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo $__env->yieldContent('title','Restoran Cipta Nuansa'); ?> — Sistem Informasi Profil dan Reservasi Restoran Cipta Nuansa</title>
  <link rel="stylesheet" href="<?php echo e(asset('vendor/bootstrap/css/bootstrap.min.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
</head>
<body>
<header class="navbar-cn sticky-top">
  <div class="container">
    <nav class="navbar navbar-expand-lg p-0" aria-label="Navigasi utama">
      <a class="navbar-brand d-flex align-items-center gap-3" href="<?php echo e(route('home')); ?>">
        <?php echo $__env->make('partials.logo', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <span><span class="brand-name d-block">Restoran Cipta Nuansa</span><span class="brand-sub d-block">Lesehan Keluarga Nusantara</span></span>
      </a>
      <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navPublik" aria-controls="navPublik" aria-expanded="false" aria-label="Buka navigasi"><span class="navbar-toggler-icon"></span></button>
      <div class="collapse navbar-collapse" id="navPublik">
        <div class="navbar-nav mx-auto align-items-lg-center">
          <a class="nav-link-cn <?php echo e(request()->routeIs('home') ? 'active' : ''); ?>" href="<?php echo e(route('home')); ?>">Beranda</a>
          <a class="nav-link-cn <?php echo e(request()->routeIs('menus.index') ? 'active' : ''); ?>" href="<?php echo e(route('menus.index')); ?>">Menu</a>
          <a class="nav-link-cn <?php echo e(request()->routeIs('reservations.create') || request()->routeIs('reservations.store') ? 'active' : ''); ?>" href="<?php echo e(route('reservations.create')); ?>">Reservasi</a>
          <a class="nav-link-cn <?php echo e(request()->routeIs('reservations.status') ? 'active' : ''); ?>" href="<?php echo e(route('reservations.status')); ?>">Status Reservasi</a>
        </div>
        <a class="btn btn-outline-brown rounded-pill px-4 py-2" href="<?php echo e(route('admin.login')); ?>">♟ Login Admin</a>
      </div>
    </nav>
  </div>
</header>
<main><?php echo $__env->yieldContent('content'); ?></main>
<?php echo $__env->yieldContent('footer', View::make('partials.footer')); ?>
<script src="<?php echo e(asset('vendor/bootstrap/js/bootstrap.bundle.min.js')); ?>"></script>
<script src="<?php echo e(asset('js/app.js')); ?>"></script>
</body>
</html>
<?php /**PATH C:\laragon\www\cipta-nuansa-reservasi\resources\views/layouts/app.blade.php ENDPATH**/ ?>