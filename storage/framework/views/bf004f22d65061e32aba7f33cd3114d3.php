<?php $__env->startSection('title','Kelola Menu'); ?>
<?php $__env->startSection('subtitle','Kelola daftar makanan dan minuman yang tersedia di Restoran Cipta Nuansa.'); ?>
<?php $__env->startSection('content'); ?>
<form method="GET" action="<?php echo e(route('admin.menus.index')); ?>" class="card-cn p-4 mb-4">
  <div class="d-flex flex-column flex-lg-row justify-content-between gap-3">
    <a href="<?php echo e(route('admin.menus.create')); ?>" class="btn btn-brown align-self-start">＋ Tambah Menu</a>
    <div class="search-box" style="min-width:min(420px,100%)">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
      <input class="form-control" type="search" name="search" value="<?php echo e(request('search')); ?>" placeholder="Cari nama menu atau hidangan..." aria-label="Cari menu">
      <?php if(request('category')): ?><input type="hidden" name="category" value="<?php echo e(request('category')); ?>"><?php endif; ?>
    </div>
  </div>
  <hr>
  <div class="d-flex flex-wrap gap-2">
    <a class="pill-filter <?php echo e(!request('category') ? 'active' : ''); ?>" href="<?php echo e(route('admin.menus.index', array_filter(['search'=>request('search')]))); ?>">▦ Semua</a>
    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <a class="pill-filter <?php echo e(request('category') === $category->slug ? 'active' : ''); ?>" href="<?php echo e(route('admin.menus.index', array_filter(['category'=>$category->slug,'search'=>request('search')]))); ?>"><?php echo e($category->name === 'Paket Keluarga' ? 'Paket' : $category->name); ?></a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>
</form>

<section class="card-cn p-4">
  <div class="d-flex justify-content-between align-items-center gap-3 mb-2">
    <h2 class="h4 mb-0">Daftar Menu Restoran</h2>
    <span class="small text-muted-cn">Menampilkan <?php echo e($menus->total()); ?> menu</span>
  </div>
  <div class="table-responsive">
    <table class="table table-cn align-middle">
      <thead><tr><th>Foto Menu</th><th>Nama Menu</th><th>Kategori</th><th>Harga</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
      <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $menus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td><img class="thumb" src="<?php echo e($menu->image_url); ?>" alt="<?php echo e($menu->name); ?>"></td>
          <td><strong><?php echo e($menu->name); ?></strong><div class="small text-muted-cn"><?php echo e($menu->badge_label ?? ($menu->is_featured ? 'Menu Favorit' : $menu->category->description)); ?></div></td>
          <td><?php echo e($menu->category->name === 'Paket Keluarga' ? 'Paket' : $menu->category->name); ?></td>
          <td class="fw-semibold"><?php echo e($menu->formatted_price); ?></td>
          <td><span class="badge-soft <?php echo e($menu->status === 'tersedia' ? 'badge-green' : 'badge-pink'); ?>"><?php echo e($menu->status_label); ?></span></td>
          <td class="text-end text-nowrap">
            <a class="btn-pill btn-detail" href="<?php echo e(route('admin.menus.show',$menu)); ?>">Detail</a>
            <a class="btn-pill btn-edit" href="<?php echo e(route('admin.menus.edit',$menu)); ?>">Edit</a>
            <form method="POST" action="<?php echo e(route('admin.menus.destroy',$menu)); ?>" class="d-inline" data-confirm="Menu <?php echo e($menu->name); ?> akan dihapus dari daftar menu dan tidak dapat dikembalikan." data-confirm-title="Hapus Menu?" data-confirm-button="Ya, Hapus Menu" data-confirm-variant="danger">
              <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
              <button class="btn-pill btn-delete border-0" type="submit">Hapus</button>
            </form>
          </td>
        </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="6" class="text-center text-muted-cn py-5">Menu tidak ditemukan.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
  <div class="mt-3"><?php echo e($menus->links()); ?></div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\cipta-nuansa-reservasi\resources\views/admin/menus/index.blade.php ENDPATH**/ ?>