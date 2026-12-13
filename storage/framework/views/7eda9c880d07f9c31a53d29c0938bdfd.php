<?php $__env->startSection('title','Kelola Reservasi'); ?>
<?php $__env->startSection('subtitle','Kelola data reservasi pelanggan Restoran Cipta Nuansa.'); ?>
<?php $__env->startSection('content'); ?>
<section class="card-cn p-4 p-md-5 mb-4">
  <span class="badge-soft badge-green mb-3">⌂ Area Indoor • Outdoor • Lesehan</span>
  <h2 class="h3" style="max-width:34rem">Pantau Antrean Reservasi &amp; Verifikasi Pembayaran DP</h2>
  <p class="text-muted-cn mb-0" style="max-width:44rem">Periksa bukti transfer uang muka pelanggan, tetapkan area tempat duduk, dan terbitkan QR Code konfirmasi reservasi dengan cepat.</p>
</section>

<div class="row g-4 mb-4">
  <div class="col-md-6 col-xl-3"><div class="stat-card d-flex justify-content-between"><div><div class="text-muted-cn small">Total Reservasi Hari Ini</div><div class="num"><?php echo e($stats['today']); ?></div><div class="small text-muted-cn"><?php echo e(now()->locale('id')->translatedFormat('l, d M Y')); ?></div></div><span class="stat-icon icon-peach">▦</span></div></div>
  <div class="col-md-6 col-xl-3"><div class="stat-card d-flex justify-content-between"><div><div class="text-muted-cn small">Menunggu Verifikasi</div><div class="num" style="color:var(--brown)"><?php echo e($stats['waiting']); ?></div><div class="small text-muted-cn">Butuh pengecekan DP</div></div><span class="stat-icon icon-cream">⏳</span></div></div>
  <div class="col-md-6 col-xl-3"><div class="stat-card d-flex justify-content-between"><div><div class="text-muted-cn small">Reservasi Dikonfirmasi</div><div class="num" style="color:var(--green)"><?php echo e($stats['confirmed']); ?></div><div class="small text-muted-cn">Siap disambut</div></div><span class="stat-icon icon-green">✔</span></div></div>
  <div class="col-md-6 col-xl-3"><div class="stat-card d-flex justify-content-between"><div><div class="text-muted-cn small">Reservasi Selesai</div><div class="num" style="color:#1D4E6B"><?php echo e($stats['completed']); ?></div><div class="small text-muted-cn">Kunjungan tuntas</div></div><span class="stat-icon icon-blue">✔</span></div></div>
</div>

<form method="GET" action="<?php echo e(route('admin.reservations.index')); ?>" class="card-cn p-4 mb-4">
  <div class="d-flex flex-column flex-lg-row gap-3">
    <div class="search-box flex-grow-1">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
      <input class="form-control" type="search" name="search" value="<?php echo e(request('search')); ?>" placeholder="Cari nama pelanggan atau kode reservasi..." aria-label="Cari reservasi">
    </div>
    <input class="form-control" type="date" name="date" value="<?php echo e(request('date')); ?>" aria-label="Filter tanggal" style="max-width:220px">
    <?php if(request('status')): ?><input type="hidden" name="status" value="<?php echo e(request('status')); ?>"><?php endif; ?>
    <button class="btn btn-brown" type="submit">↻ Refresh</button>
  </div>
  <div class="d-flex flex-wrap gap-2 mt-3">
    <a class="pill-filter <?php echo e(!request('status') ? 'active' : ''); ?>" href="<?php echo e(route('admin.reservations.index', array_filter(['search'=>request('search'),'date'=>request('date')]))); ?>">Semua</a>
    <?php $__currentLoopData = ['menunggu_verifikasi'=>'Menunggu Verifikasi','dikonfirmasi'=>'Dikonfirmasi','selesai'=>'Selesai','dibatalkan'=>'Dibatalkan']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value=>$label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <a class="pill-filter <?php echo e(request('status') === $value ? 'active' : ''); ?>" href="<?php echo e(route('admin.reservations.index', array_filter(['status'=>$value,'search'=>request('search'),'date'=>request('date')]))); ?>"><?php echo e($label); ?></a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>
</form>

<section class="card-cn p-4">
  <div class="d-flex justify-content-between align-items-center gap-3 mb-2">
    <h2 class="h4 mb-0">Daftar Reservasi Pelanggan</h2>
    <span class="small text-muted-cn">Menampilkan <?php echo e($reservations->total()); ?> reservasi</span>
  </div>
  <div class="table-responsive">
    <table class="table table-cn align-middle">
      <thead><tr><th>Kode Reservasi</th><th>Nama Pelanggan</th><th>Nomor Handphone</th><th>Tanggal</th><th>Jam</th><th>Area</th><th>Pengunjung</th><th>Status DP</th><th>Status Reservasi</th><th class="text-end">Aksi</th></tr></thead>
      <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $reservations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reservation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
          <td><a class="fw-bold" href="<?php echo e(route('admin.reservations.show',$reservation)); ?>"><?php echo e($reservation->code); ?></a></td>
          <td><?php echo e($reservation->customer_name); ?></td>
          <td><?php echo e($reservation->phone); ?></td>
          <td><?php echo e($reservation->formatted_date); ?></td>
          <td><?php echo e($reservation->formatted_time); ?></td>
          <td><?php echo e($reservation->area_label); ?></td>
          <td><?php echo e($reservation->guest_count); ?> Orang</td>
          <td><span class="badge-soft <?php echo e($reservation->payment?->status_badge_class ?? 'badge-cream'); ?>"><?php echo e($reservation->payment?->status_label ?? '—'); ?></span></td>
          <td><span class="badge-soft <?php echo e($reservation->status_badge_class); ?>"><?php echo e($reservation->status_label); ?></span></td>
          <td class="text-end text-nowrap">
            <a class="btn-pill btn-detail" href="<?php echo e(route('admin.reservations.show',$reservation)); ?>">Detail</a>
            <?php if($reservation->status === 'menunggu_verifikasi'): ?>
              <a class="btn-pill btn-edit" href="<?php echo e(route('admin.reservations.show',$reservation)); ?>">Verifikasi</a>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="10" class="text-center text-muted-cn py-5">Reservasi tidak ditemukan.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
  <div class="mt-3"><?php echo e($reservations->links()); ?></div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\cipta-nuansa-reservasi\resources\views/admin/reservations/index.blade.php ENDPATH**/ ?>