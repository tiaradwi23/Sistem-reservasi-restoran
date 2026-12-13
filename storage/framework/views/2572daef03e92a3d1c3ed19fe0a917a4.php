<?php if(session('success')): ?>
  <div class="alert alert-success border-0 shadow-sm" role="alert"><?php echo e(session('success')); ?></div>
<?php endif; ?>
<?php if($errors->any()): ?>
  <div class="alert alert-danger border-0 shadow-sm" role="alert">
    <strong>Periksa kembali isian Anda:</strong>
    <ul class="mb-0 mt-1"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
  </div>
<?php endif; ?>
<?php /**PATH C:\laragon\www\cipta-nuansa-reservasi\resources\views/partials/alerts.blade.php ENDPATH**/ ?>