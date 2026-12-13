<?php $__env->startSection('title','Detail Reservasi'); ?>
<?php $__env->startSection('subtitle','Kelola data reservasi pelanggan Restoran Cipta Nuansa.'); ?>
<?php $__env->startSection('content'); ?>
<div class="row g-4 align-items-start">
  <div class="col-xl-8">
    <article class="card-cn p-4 p-md-5 mb-4">
      <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 border-bottom pb-3 mb-4">
        <div><div class="eyebrow text-muted-cn">Detail Pemesanan Meja</div><h2 class="h3 mt-1 mb-0" style="color:var(--brown)"><?php echo e($reservation->code); ?></h2></div>
        <span class="badge-soft <?php echo e($reservation->status_badge_class); ?>"><?php echo e($reservation->status_label); ?></span>
      </div>
      <div class="row g-3 detail-grid">
        <?php $__currentLoopData = [
          ['Nama Pelanggan',$reservation->customer_name],['Email',$reservation->email],
          ['Nomor Handphone',$reservation->phone],['Tanggal Reservasi',$reservation->formatted_date],
          ['Jam Reservasi',$reservation->formatted_time.' WIB'],['Jumlah Pengunjung',$reservation->guest_count.' Orang'],
          ['Area yang Dipilih',$reservation->area_detail_label],['Kapasitas Meja','Meja '.$reservation->table_capacity.' Orang'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label,$value]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-sm-6"><div class="detail-box"><div class="label"><?php echo e($label); ?></div><div class="value"><?php echo e($value); ?></div></div></div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <div class="col-12"><div class="detail-box"><div class="label">Catatan Tambahan</div><div><?php echo e($reservation->notes ?: '—'); ?></div></div></div>
      </div>
    </article>

    <article class="card-cn p-4 p-md-5">
      <h2 class="h4 mb-3">Pembayaran DP</h2>
      <?php if($reservation->payment): ?>
        <div class="row g-4 align-items-start">
          <div class="col-md-6">
            <a class="payment-proof" href="<?php echo e($reservation->payment->proof_url); ?>" target="_blank" rel="noopener">
              <img src="<?php echo e($reservation->payment->proof_url); ?>" alt="Bukti pembayaran DP <?php echo e($reservation->code); ?>">
            </a>
            <div class="small text-muted-cn mt-2">Klik gambar untuk membuka bukti pembayaran ukuran penuh.</div>
          </div>
          <div class="col-md-6 payment-summary">
            <div class="detail-box"><div class="label">Nama Pengirim</div><div class="value"><?php echo e($reservation->payment->sender_name); ?></div></div>
            <div class="detail-box"><div class="label">Nominal Transfer</div><div class="value"><?php echo e($reservation->payment->formatted_amount); ?></div></div>
            <div class="detail-box flex-row justify-content-between align-items-center gap-3"><span>Status DP</span><span class="badge-soft <?php echo e($reservation->payment->status_badge_class); ?>"><?php echo e($reservation->payment->status_label); ?></span></div>
            <?php if($reservation->payment->verified_at): ?>
              <div class="small text-muted-cn">Diverifikasi <?php echo e($reservation->payment->verified_at->locale('id')->translatedFormat('d M Y, H:i')); ?> WIB oleh <?php echo e($reservation->payment->verifier?->name ?? 'admin'); ?>.</div>
            <?php endif; ?>
            <?php if($reservation->payment->rejection_note): ?>
              <div class="alert alert-danger mt-3 mb-0">Catatan penolakan: <?php echo e($reservation->payment->rejection_note); ?></div>
            <?php endif; ?>
          </div>
        </div>

        <?php if($reservation->status === 'menunggu_verifikasi' && $reservation->payment->status === 'menunggu_verifikasi'): ?>
          <div class="verification-actions">
            <section class="action-panel">
              <h3 class="h5 mb-2">Setujui Pembayaran</h3>
              <p class="text-muted-cn small mb-3">Status DP akan menjadi Lunas DP dan reservasi otomatis Dikonfirmasi.</p>
              <form method="POST" action="<?php echo e(route('admin.reservations.approve-payment',$reservation)); ?>" data-confirm="Pembayaran DP reservasi <?php echo e($reservation->code); ?> akan dinyatakan lunas dan status reservasi berubah menjadi Dikonfirmasi." data-confirm-title="Setujui Pembayaran DP?" data-confirm-button="Ya, Setujui & Konfirmasi" data-confirm-variant="success">
                <?php echo csrf_field(); ?>
                <button class="btn btn-brown w-100" type="submit">✔ Setujui DP &amp; Konfirmasi</button>
              </form>
            </section>

            <section class="action-panel">
              <h3 class="h5 mb-2">Tolak Pembayaran</h3>
              <p class="text-muted-cn small mb-3">Reservasi akan Dibatalkan. Alasan penolakan dapat dilihat oleh pelanggan.</p>
              <form method="POST" action="<?php echo e(route('admin.reservations.reject-payment',$reservation)); ?>" data-confirm="Pembayaran DP reservasi <?php echo e($reservation->code); ?> akan ditolak dan reservasi dibatalkan. Alasan penolakan yang Anda tulis akan ditampilkan kepada pelanggan." data-confirm-title="Tolak Pembayaran DP?" data-confirm-button="Ya, Tolak & Batalkan" data-confirm-variant="danger">
                <?php echo csrf_field(); ?>
                <label class="form-label" for="rejection_note">Alasan Penolakan (opsional)</label>
                <input class="form-control" id="rejection_note" name="rejection_note" placeholder="Contoh: nominal transfer tidak sesuai">
                <button class="btn btn-outline-danger rounded-4 w-100 mt-3" type="submit">Tolak Pembayaran</button>
              </form>
            </section>
          </div>
        <?php endif; ?>
      <?php else: ?>
        <p class="text-muted-cn mb-0">Belum ada data pembayaran untuk reservasi ini.</p>
      <?php endif; ?>
    </article>
  </div>

  <aside class="col-xl-4 d-flex flex-column gap-4 admin-detail-aside">
    <?php if($qrDataUri): ?>
    <section class="qr-panel">
      <div class="fw-bold mb-3" style="color:var(--green)">✔ QR Code Check-In</div>
      <img class="qr" src="<?php echo e($qrDataUri); ?>" alt="QR Code check-in reservasi <?php echo e($reservation->code); ?>">
      <p class="text-muted-cn small mt-3 mb-0">QR Code yang sama ditampilkan kepada pelanggan pada halaman Status Reservasi.</p>
    </section>
    <?php else: ?>
    <section class="card-cn p-4 text-center">
      <h2 class="h5">QR Code Check-In</h2>
      <p class="text-muted-cn small mb-0">QR Code tersedia setelah pembayaran DP disetujui dan reservasi Dikonfirmasi.</p>
    </section>
    <?php endif; ?>

    <section class="card-cn p-4">
      <h2 class="h5 mb-3">Ubah Status Reservasi</h2>
      <?php
        $options = match($reservation->status) {
          'menunggu_verifikasi' => ['dibatalkan'=>'Dibatalkan'],
          'dikonfirmasi' => ['selesai'=>'Selesai','dibatalkan'=>'Dibatalkan'],
          default => [],
        };
      ?>
      <?php if($options): ?>
      <form method="POST" action="<?php echo e(route('admin.reservations.update-status',$reservation)); ?>">
        <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
        <label class="form-label" for="status">Status Baru</label>
        <select class="form-select <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="status" name="status" required>
          <?php $__currentLoopData = $options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value=>$label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($value); ?>"><?php echo e($label); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        <button class="btn btn-brown w-100 mt-3" type="submit">Simpan Status</button>
      </form>
      <?php else: ?>
        <p class="text-muted-cn small mb-0">Reservasi berstatus <?php echo e($reservation->status_label); ?> tidak dapat diubah lagi.</p>
      <?php endif; ?>
      <a href="<?php echo e(route('admin.reservations.index')); ?>" class="btn btn-cream w-100 mt-3">Kembali ke Daftar Reservasi</a>
    </section>
  </aside>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\cipta-nuansa-reservasi\resources\views/admin/reservations/show.blade.php ENDPATH**/ ?>