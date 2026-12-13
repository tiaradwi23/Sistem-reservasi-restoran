<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo $__env->yieldContent('title','Dashboard'); ?> — Panel Admin Cipta Nuansa</title>
  <link rel="stylesheet" href="<?php echo e(asset('vendor/bootstrap/css/bootstrap.min.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('css/app.css?v=20261213-3')); ?>">
</head>
<body class="admin-body">
<?php $admin = auth()->user(); $initials = collect(explode(' ', $admin->name))->map(fn($p)=>mb_substr($p,0,1))->take(2)->implode(''); ?>
<aside class="admin-sidebar" aria-label="Navigasi admin">
  <a href="<?php echo e(route('admin.dashboard')); ?>" class="d-flex align-items-center gap-3 mb-4 text-dark">
    <?php echo $__env->make('partials.logo', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <span><strong class="d-block lh-sm">Cipta Nuansa</strong><span class="small text-muted-cn">Panel Admin</span></span>
  </a>
  <div class="profile-card">
    <span class="avatar"><?php echo e($initials); ?></span>
    <span><strong class="d-block lh-sm"><?php echo e($admin->name); ?></strong><span class="small" style="color:var(--green)">Admin Restoran</span></span>
  </div>
  <div class="side-label">MENU UTAMA</div>
  <nav>
    <a class="side-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('admin.dashboard')); ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><rect x="3" y="3" width="8" height="8" rx="2"/><rect x="13" y="3" width="8" height="8" rx="2"/><rect x="3" y="13" width="8" height="8" rx="2"/><rect x="13" y="13" width="8" height="8" rx="2"/></svg>Dashboard</a>
    <a class="side-link <?php echo e(request()->routeIs('admin.menus.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.menus.index')); ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"><path d="M6 3v8M3.5 3v4a2.5 2.5 0 0 0 5 0V3M6 11v10M17 3c-2 2-2.5 6 0 8v10"/></svg>Kelola Menu</a>
    <a class="side-link <?php echo e(request()->routeIs('admin.reservations.*') ? 'active' : ''); ?>" href="<?php echo e(route('admin.reservations.index')); ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>Kelola Reservasi</a>
  </nav>
  <div class="mt-auto border-top pt-3">
    <form method="POST" action="<?php echo e(route('admin.logout')); ?>">
      <?php echo csrf_field(); ?>
      <button class="logout-link" type="submit">⇤ Logout</button>
    </form>
  </div>
</aside>
<div class="admin-main">
  <header class="admin-topbar">
    <div class="d-flex align-items-center gap-3">
      <button class="btn btn-outline-brown d-lg-none px-3 py-2" type="button" data-sidebar-toggle aria-label="Buka menu admin">☰</button>
      <div>
        <h1 class="h3 mb-0"><?php echo $__env->yieldContent('title','Dashboard'); ?></h1>
        <div class="small text-muted-cn"><?php echo $__env->yieldContent('subtitle', now()->locale('id')->translatedFormat('l, d F Y') . ' • ' . now()->format('H:i') . ' WIB'); ?></div>
      </div>
    </div>
    <div class="d-flex align-items-center gap-3">
      <a href="<?php echo e(route('admin.reservations.index',['status'=>'menunggu_verifikasi'])); ?>" class="social-dot position-relative" aria-label="Notifikasi reservasi menunggu verifikasi">🔔</a>
      <span class="vr d-none d-sm-block"></span>
      <span class="avatar sm"><?php echo e($initials); ?></span>
      <span class="d-none d-sm-block"><strong class="d-block lh-sm"><?php echo e($admin->name); ?></strong><span class="small text-muted-cn">Admin</span></span>
    </div>
  </header>
  <main class="admin-content">
    <?php echo $__env->make('partials.alerts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->yieldContent('content'); ?>
  </main>
</div>
<?php echo $__env->make('partials.confirm-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<script src="<?php echo e(asset('vendor/bootstrap/js/bootstrap.bundle.min.js')); ?>"></script>
<script src="<?php echo e(asset('js/app.js?v=20261213-3')); ?>"></script>
</body>
</html>
<?php /**PATH C:\laragon\www\cipta-nuansa-reservasi\resources\views/layouts/admin.blade.php ENDPATH**/ ?>