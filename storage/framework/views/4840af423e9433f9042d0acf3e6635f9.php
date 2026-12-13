<?php $__env->startSection('title','Detail Menu'); ?>
<?php $__env->startSection('subtitle','Kelola daftar makanan dan minuman yang tersedia di Restoran Cipta Nuansa.'); ?>
<?php $__env->startSection('content'); ?>
<section class="card-cn overflow-hidden" style="max-width:900px">
  <img src="<?php echo e($menu->image_url); ?>" alt="<?php echo e($menu->name); ?>" class="w-100" style="height:340px;object-fit:cover">
  <div class="p-4 p-md-5">
    <div class="d-flex flex-wrap gap-2 mb-3">
      <span class="badge-soft <?php echo e($menu->category->badge_class); ?>"><?php echo e($menu->category->name); ?></span>
      <?php if($menu->badge_label): ?><span class="badge-soft badge-brown"><?php echo e($menu->badge_label); ?></span><?php endif; ?>
      <span class="badge-soft <?php echo e($menu->status === 'tersedia' ? 'badge-green' : 'badge-pink'); ?>"><?php echo e($menu->status_label); ?></span>
      <?php if($menu->is_featured): ?><span class="badge-soft badge-cream">Menu Favorit Beranda</span><?php endif; ?>
    </div>
    <h2><?php echo e($menu->name); ?></h2>
    <p class="text-muted-cn"><?php echo e($menu->description); ?></p>
    <div class="fs-4 fw-bold" style="color:var(--brown)"><?php echo e($menu->formatted_price); ?></div>
    <div class="d-flex flex-wrap gap-3 mt-4">
      <a class="btn btn-brown" href="<?php echo e(route('admin.menus.edit',$menu)); ?>">Edit Menu</a>
      <a class="btn btn-cream" href="<?php echo e(route('admin.menus.index')); ?>">Kembali ke Daftar Menu</a>
    </div>
  </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\cipta-nuansa-reservasi\resources\views/admin/menus/show.blade.php ENDPATH**/ ?>