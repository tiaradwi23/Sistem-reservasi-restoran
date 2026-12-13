<?php $__env->startSection('title','Cek Status Reservasi'); ?>
<?php $__env->startSection('content'); ?>
<section class="hero text-center">
  <div class="container">
    <span class="badge-soft badge-green mb-3">▦ Lacak Pemesanan Tanpa Login</span>
    <h1>Cek Status Reservasi</h1>
    <p class="text-muted-cn mt-3">Masukkan kode reservasi untuk melihat status pemesanan meja Anda.</p>
  </div>
</section>

<section class="section pt-4">
  <div class="container">
    <?php echo $__env->make('partials.alerts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <form method="GET" action="<?php echo e(route('reservations.status')); ?>" class="card-cn p-4 mx-auto mb-4" style="max-width:900px">
      <label class="form-label" for="code">Kode Reservasi</label>
      <div class="d-flex flex-column flex-md-row gap-3">
        <input class="form-control flex-grow-1" id="code" name="code" value="<?php echo e($code); ?>" placeholder="Contoh: CN-2026-0411" required>
        <button class="btn btn-brown px-5" type="submit">⌕ Cari Reservasi</button>
      </div>
      <div class="mt-3 small">
        <span class="text-muted-cn me-2">Coba kode contoh:</span>
        <a class="chip-code badge-green" href="<?php echo e(route('reservations.status',['code'=>'CN-2026-0411'])); ?>">CN-2026-0411 (Dikonfirmasi)</a>
        <a class="chip-code badge-peach" href="<?php echo e(route('reservations.status',['code'=>'CN-2026-0412'])); ?>">CN-2026-0412 (Menunggu)</a>
        <a class="chip-code badge-blue" href="<?php echo e(route('reservations.status',['code'=>'CN-2026-0410'])); ?>">CN-2026-0410 (Selesai)</a>
        <a class="chip-code badge-pink" href="<?php echo e(route('reservations.status',['code'=>'CN-2026-0409'])); ?>">CN-2026-0409 (Dibatalkan)</a>
      </div>
    </form>

    <?php if($notFound): ?>
      <div class="alert alert-warning border-0 shadow-sm mx-auto" style="max-width:900px">Kode reservasi <strong><?php echo e($code); ?></strong> tidak ditemukan. Periksa kembali kode yang Anda terima setelah mengirim reservasi.</div>
    <?php endif; ?>

    <?php if($reservation): ?>
    <div class="row g-4 align-items-start">
      <div class="col-lg-8">
        <article class="card-cn p-4 p-md-5">
          <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 border-bottom pb-3 mb-4">
            <div><div class="eyebrow text-muted-cn">Detail Pemesanan Meja</div><h2 class="h3 mt-1 mb-0" style="color:var(--brown)"><?php echo e($reservation->code); ?></h2></div>
            <span class="badge-soft <?php echo e($reservation->status_badge_class); ?>"><?php echo e($reservation->status_label); ?></span>
          </div>
          <div class="row g-3">
            <div class="col-md-7">
              <div class="row g-3">
                <div class="col-sm-6"><div class="detail-box"><div class="label">Nama Pelanggan</div><div class="value"><?php echo e($reservation->customer_name); ?></div></div></div>
                <div class="col-sm-6"><div class="detail-box"><div class="label">Tanggal Reservasi</div><div class="value"><?php echo e($reservation->formatted_date); ?></div></div></div>
                <div class="col-sm-6"><div class="detail-box"><div class="label">Jam Reservasi</div><div class="value"><?php echo e($reservation->formatted_time); ?> WIB</div></div></div>
                <div class="col-sm-6"><div class="detail-box"><div class="label">Jumlah Pengunjung</div><div class="value"><?php echo e($reservation->guest_count); ?> Orang</div></div></div>
                <div class="col-sm-6"><div class="detail-box"><div class="label">Area yang Dipilih</div><div class="value" style="color:var(--brown)"><?php echo e($reservation->area_detail_label); ?></div></div></div>
                <div class="col-sm-6"><div class="detail-box"><div class="label">Kapasitas Meja</div><div class="value">Meja <?php echo e($reservation->table_capacity); ?> Orang</div></div></div>
                <div class="col-12"><div class="detail-box d-flex justify-content-between align-items-center"><span>Status Pembayaran DP</span><span class="badge-soft <?php echo e($reservation->payment?->status_badge_class ?? 'badge-cream'); ?>"><?php echo e($reservation->payment?->status_label ?? 'Belum Ada Pembayaran'); ?></span></div></div>
                <?php if($reservation->payment?->rejection_note): ?>
                <div class="col-12"><div class="alert alert-danger mb-0">Catatan penolakan: <?php echo e($reservation->payment->rejection_note); ?></div></div>
                <?php endif; ?>
              </div>
            </div>
            <div class="col-md-5">
              <?php if($qrDataUri): ?>
              <div class="qr-panel">
                <div class="fw-bold mb-3" style="color:var(--green)">✔ QR Code Check-In</div>
                <img class="qr" src="<?php echo e($qrDataUri); ?>" alt="QR Code check-in reservasi <?php echo e($reservation->code); ?>">
                <p class="text-muted-cn small mt-3 mb-0">Tunjukkan QR Code ini kepada petugas penerima tamu saat Anda tiba di Restoran Cipta Nuansa.</p>
              </div>
              <?php else: ?>
              <div class="qr-panel d-flex flex-column justify-content-center">
                <div class="fw-bold mb-2">QR Code Check-In</div>
                <p class="text-muted-cn small mb-0">QR Code akan tersedia setelah pembayaran DP diverifikasi dan reservasi berstatus Dikonfirmasi.</p>
              </div>
              <?php endif; ?>
            </div>
          </div>
        </article>
      </div>
      <aside class="col-lg-4 d-flex flex-column gap-4">
        <img src="<?php echo e(asset('images/suasana-1.jpg')); ?>" alt="Foto suasana restoran" class="w-100 border" style="border-radius:28px;min-height:220px;object-fit:cover">
        <div class="card-cn p-4">
          <h2 class="h4 mb-4">Informasi Restoran</h2>
          <div class="info-row"><span class="info-icon">◷</span><div><strong>Jam Operasional</strong><div class="text-muted-cn small">Setiap Hari • 10:00 – 22:00 WIB</div></div></div>
          <div class="info-row"><span class="info-icon">☎</span><div><strong>Nomor Telepon</strong><div class="text-muted-cn small">(0251) 832-4567</div></div></div>
          <div class="info-row"><span class="info-icon">⌖</span><div><strong>Alamat Restoran</strong><div class="text-muted-cn small">Jl. Raya Nuansa Asri No. 88, Bogor, Jawa Barat</div></div></div>
          <div class="note-cream small">◉ Ingin mengubah jadwal reservasi? Silakan hubungi tim kami melalui nomor telepon restoran minimal 3 jam sebelum kedatangan.</div>
        </div>
      </aside>
    </div>
    <?php endif; ?>

    <div class="d-flex flex-wrap justify-content-center gap-3 mt-5">
      <a href="<?php echo e(route('home')); ?>" class="btn btn-outline-brown">⌂ Kembali ke Beranda</a>
      <a href="<?php echo e(route('reservations.create')); ?>" class="btn btn-brown">⊕ Buat Reservasi Baru</a>
    </div>
  </div>
</section>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('footer'); ?><?php echo $__env->make('partials.footer', ['variant'=>'simple'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\cipta-nuansa-reservasi\resources\views/reservations/status.blade.php ENDPATH**/ ?>