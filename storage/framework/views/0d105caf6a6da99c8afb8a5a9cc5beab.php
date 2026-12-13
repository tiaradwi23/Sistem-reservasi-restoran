<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login Admin — Restoran Cipta Nuansa</title>
  <link rel="stylesheet" href="<?php echo e(asset('vendor/bootstrap/css/bootstrap.min.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('css/app.css?v=20261213-2')); ?>">
</head>
<body>
<main class="login-wrap">
  <div class="container">
    <div class="row g-4 align-items-stretch">
      <div class="col-lg-7">
        <section class="login-left">
          <span class="badge-soft badge-green mb-3">♧ Suasana Lesehan Keluarga • Indoor &amp; Outdoor</span>
          <h1 class="display-6">Selamat Datang di<br>Restoran Cipta Nuansa</h1>
          <p class="text-muted-cn mt-3" style="max-width:36rem">Kelola profil restoran, menu, dan reservasi pelanggan dengan lebih mudah, cepat, dan efisien melalui Sistem Informasi Restoran Cipta Nuansa.</p>
          <div class="hero-img mt-4">
            <img src="<?php echo e(asset('images/hero-pendopo.jpg')); ?>" alt="Foto pendopo Restoran Cipta Nuansa" style="min-height:280px">
            <div class="position-absolute bottom-0 start-0 p-4 text-white">
              <div class="small text-uppercase" style="letter-spacing:.12em">Restoran Keluarga</div>
              <div class="fw-bold fs-5">Hangat, Asri &amp; Nyaman untuk Setiap Momen</div>
              <span class="badge-soft mt-2" style="background:#fff;color:var(--brown)">★ Lesehan &amp; Pendopo Kayu</span>
            </div>
          </div>
          <div class="d-flex justify-content-between mt-4 mb-3 small"><span>Sekilas Pengalaman Cipta Nuansa</span><span class="text-muted-cn">Kuliner &amp; Pelayanan</span></div>
          <div class="mini-cards">
            <?php $__currentLoopData = ['Hidangan Khas Nusantara','Minuman Segar Alami','Dapur & Chef Handal','Pelayanan Ramah','Kebersamaan Keluarga']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <div class="mini-card"><?php echo e($label); ?></div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </div>
        </section>
      </div>
      <div class="col-lg-5 d-flex align-items-center">
        <section class="login-card w-100">
          <div class="gold-line"></div>
          <div class="text-center mb-4">
            <div class="d-flex justify-content-center mb-3"><?php echo $__env->make('partials.logo', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
            <div class="small" style="color:var(--green)">Restoran Cipta Nuansa</div>
            <h1 class="h2 mt-1">Login Admin</h1>
            <p class="text-muted-cn small">Silakan masuk untuk mengakses Dashboard Admin dan mengelola seluruh data restoran.</p>
          </div>
          <?php echo $__env->make('partials.alerts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
          <form method="POST" action="<?php echo e(route('admin.login.store')); ?>" novalidate>
            <?php echo csrf_field(); ?>
            <div class="mb-3">
              <label class="form-label" for="email">Email</label>
              <input class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="email" type="email" name="email" value="<?php echo e(old('email')); ?>" placeholder="admin@ciptanuansa.id" required autofocus>
              <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="mb-3">
              <label class="form-label" for="password">Password</label>
              <div class="input-group">
                <input class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="password" type="password" name="password" placeholder="Masukkan kata sandi Anda" required>
                <button class="btn btn-outline-secondary" type="button" data-toggle-password="password" aria-label="Tampilkan password">👁</button>
              </div>
              <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-4">
              <div class="form-check"><input class="form-check-input" type="checkbox" id="remember" name="remember" value="1"><label class="form-check-label" for="remember">Ingat Saya</label></div>
              <span class="small fw-semibold" style="color:var(--brown)" title="Hubungi pengelola sistem untuk mengatur ulang password">Lupa Password?</span>
            </div>
            <button class="btn btn-brown w-100 py-3" type="submit">⇥ Masuk</button>
            <a href="<?php echo e(route('home')); ?>" class="btn btn-cream w-100 py-3 mt-3">← Kembali ke Website</a>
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
<script src="<?php echo e(asset('vendor/bootstrap/js/bootstrap.bundle.min.js')); ?>"></script>
<script src="<?php echo e(asset('js/app.js')); ?>"></script>
</body>
</html>
<?php /**PATH C:\laragon\www\cipta-nuansa-reservasi\resources\views/admin/auth/login.blade.php ENDPATH**/ ?>