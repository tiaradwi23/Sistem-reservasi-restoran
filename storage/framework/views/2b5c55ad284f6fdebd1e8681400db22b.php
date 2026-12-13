<?php $__env->startSection('title','Dashboard'); ?>
<?php $__env->startSection('content'); ?>
<section class="card-cn p-4 p-md-5 mb-4">
  <span class="badge-soft badge-green mb-3">♧ Suasana Lesehan Keluarga</span>
  <h2 class="h3" style="max-width:36rem">Selamat Bertugas, <?php echo e(explode(' ', auth()->user()->name)[0]); ?>! Pantau Reservasi &amp; Layanan Hari Ini</h2>
  <p class="text-muted-cn mb-0" style="max-width:44rem">Terdapat <?php echo e($stats['waiting']); ?> pembayaran DP yang menunggu verifikasi dan <?php echo e($stats['today_reservations']); ?> jadwal reservasi aktif untuk area pendopo indoor maupun taman outdoor.</p>
</section>

<div class="row g-4 mb-4">
  <div class="col-md-6 col-xl-3"><div class="stat-card d-flex justify-content-between"><div><div class="text-muted-cn small">Total Reservasi</div><div class="num"><?php echo e(number_format($stats['total_reservations'],0,',','.')); ?></div><div class="small text-muted-cn">Seluruh reservasi tercatat</div></div><span class="stat-icon icon-peach">▦</span></div></div>
  <div class="col-md-6 col-xl-3"><div class="stat-card d-flex justify-content-between"><div><div class="text-muted-cn small">Reservasi Hari Ini</div><div class="num"><?php echo e($stats['today_reservations']); ?></div><div class="small text-muted-cn"><?php echo e($stats['today_guests']); ?> total tamu terdaftar</div></div><span class="stat-icon icon-green">▦</span></div></div>
  <div class="col-md-6 col-xl-3"><div class="stat-card d-flex justify-content-between"><div><div class="text-muted-cn small">Menunggu Verifikasi DP</div><div class="num"><?php echo e($stats['waiting']); ?></div><div class="small" style="color:#8A6D1F">Perlu konfirmasi segera</div></div><span class="stat-icon icon-cream">▤</span></div></div>
  <div class="col-md-6 col-xl-3"><div class="stat-card d-flex justify-content-between"><div><div class="text-muted-cn small">Total Menu</div><div class="num"><?php echo e($stats['total_menus']); ?></div><div class="small text-muted-cn"><?php echo e($stats['food_menus']); ?> makanan &amp; <?php echo e($stats['drink_menus']); ?> minuman</div></div><span class="stat-icon icon-cream">⚔</span></div></div>
</div>

<div class="row g-4">
  <div class="col-xl-8">
    <section class="card-cn p-4 mb-4">
      <div class="d-flex flex-wrap justify-content-between gap-2">
        <div><h2 class="h4 mb-1">Grafik Reservasi Bulanan</h2><p class="text-muted-cn small mb-0">Jumlah reservasi pelanggan sepanjang tahun <?php echo e(now()->year); ?></p></div>
        <span class="badge-soft badge-cream">● Total Reservasi / Bulan</span>
      </div>
      <?php $max = max(1, $monthly->max()); $months=['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des']; ?>
      <div class="bar-chart" role="img" aria-label="Grafik batang reservasi bulanan tahun <?php echo e(now()->year); ?>">
        <?php $__currentLoopData = $monthly; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <div class="bar-col">
            <span class="small fw-bold"><?php echo e($value > 0 ? $value : ''); ?></span>
            <div class="bar <?php echo e($i + 1 === now()->month ? 'current' : ''); ?>" style="height:<?php echo e(max(3, round($value / $max * 130))); ?>px" title="<?php echo e($months[$i]); ?>: <?php echo e($value); ?> reservasi"></div>
            <span class="bar-label"><?php echo e($months[$i]); ?></span>
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    </section>

    <section class="card-cn p-4">
      <div class="d-flex justify-content-between align-items-start gap-3 mb-2">
        <div><h2 class="h4 mb-1">Reservasi Terbaru</h2><p class="text-muted-cn small">Daftar permintaan reservasi dan status verifikasi terbaru</p></div>
        <a class="btn btn-cream rounded-pill py-2" href="<?php echo e(route('admin.reservations.index')); ?>">Lihat Semua →</a>
      </div>
      <div class="table-responsive">
        <table class="table table-cn align-middle">
          <thead><tr><th>Kode Reservasi</th><th>Nama Pelanggan</th><th>Tanggal Reservasi</th><th>Jumlah Pengunjung</th><th>Status Reservasi</th></tr></thead>
          <tbody>
          <?php $__empty_1 = true; $__currentLoopData = $recentReservations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reservation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
              <td><a class="fw-bold" href="<?php echo e(route('admin.reservations.show',$reservation)); ?>"><?php echo e($reservation->code); ?></a></td>
              <td><?php echo e($reservation->customer_name); ?></td>
              <td><?php echo e($reservation->formatted_date); ?>, <?php echo e($reservation->formatted_time); ?></td>
              <td><?php echo e($reservation->guest_count); ?> Orang</td>
              <td><span class="badge-soft <?php echo e($reservation->status_badge_class); ?>"><?php echo e($reservation->status_label); ?></span></td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="5" class="text-center text-muted-cn py-4">Belum ada reservasi.</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    </section>
  </div>

  <div class="col-xl-4">
    <section class="card-cn p-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 mb-0">🔔 Notifikasi</h2>
        <span class="badge-soft badge-peach"><?php echo e($notifications->count()); ?> Baru</span>
      </div>
      <?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reservation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <a class="notif-item d-block text-dark" href="<?php echo e(route('admin.reservations.show',$reservation)); ?>">
          <strong><?php echo e($reservation->status === 'menunggu_verifikasi' ? 'DP Belum Diverifikasi' : 'Reservasi Hari Ini'); ?></strong>
          <div class="small text-muted-cn mt-1">
            <?php echo e($reservation->customer_name); ?> memesan area <?php echo e($reservation->area_label); ?> untuk <?php echo e($reservation->guest_count); ?> orang pukul <?php echo e($reservation->formatted_time); ?> WIB (<?php echo e($reservation->code); ?>).
          </div>
          <div class="small text-muted-cn mt-1"><?php echo e($reservation->created_at->locale('id')->diffForHumans()); ?></div>
        </a>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <p class="text-muted-cn mb-0">Tidak ada notifikasi baru. Semua reservasi sudah tertangani.</p>
      <?php endif; ?>
    </section>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\cipta-nuansa-reservasi\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>