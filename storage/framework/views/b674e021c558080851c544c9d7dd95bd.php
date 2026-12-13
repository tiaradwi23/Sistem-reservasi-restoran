<?php $__env->startSection('title','Reservasi Meja'); ?>
<?php $__env->startSection('content'); ?>
<section class="hero text-center">
  <div class="container">
    <span class="badge-soft badge-green mb-3">▦ Pemesanan Meja Online</span>
    <h1>Reservasi Meja</h1>
    <p class="text-muted-cn mx-auto mt-3" style="max-width:44rem">Isi data reservasi Anda untuk menikmati pengalaman bersantap yang nyaman di Restoran Cipta Nuansa.</p>
  </div>
</section>

<section class="section pt-4">
  <div class="container">
    <?php echo $__env->make('partials.alerts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <div class="row g-4 align-items-start">
      <div class="col-lg-8">
        <form method="POST" action="<?php echo e(route('reservations.store')); ?>" enctype="multipart/form-data" class="card-cn p-4 p-md-5" novalidate>
          <?php echo csrf_field(); ?>
          <h2 class="h4">Formulir Data Reservasi</h2>
          <p class="text-muted-cn border-bottom pb-3">Lengkapi data diri dan preferensi tempat duduk Anda.</p>

          <div class="row g-3 mt-1">
            <div class="col-md-6">
              <label class="form-label" for="customer_name">Nama Lengkap</label>
              <input class="form-control <?php $__errorArgs = ['customer_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="customer_name" name="customer_name" value="<?php echo e(old('customer_name')); ?>" placeholder="Contoh: Ratna Sari" required>
              <?php $__errorArgs = ['customer_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="email">Email</label>
              <input class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="email" type="email" name="email" value="<?php echo e(old('email')); ?>" placeholder="nama@email.id" required>
              <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="phone">Nomor Handphone</label>
              <input class="form-control <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="phone" name="phone" value="<?php echo e(old('phone')); ?>" placeholder="0812-xxxx-xxxx" required>
              <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="guest_count">Jumlah Pengunjung</label>
              <input class="form-control <?php $__errorArgs = ['guest_count'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="guest_count" type="number" min="1" max="50" name="guest_count" value="<?php echo e(old('guest_count')); ?>" placeholder="Contoh: 6" required>
              <?php $__errorArgs = ['guest_count'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="reservation_date">Tanggal Reservasi</label>
              <input class="form-control <?php $__errorArgs = ['reservation_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="reservation_date" type="date" min="<?php echo e(today()->toDateString()); ?>" name="reservation_date" value="<?php echo e(old('reservation_date')); ?>" required>
              <?php $__errorArgs = ['reservation_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="reservation_time">Jam Reservasi</label>
              <input class="form-control <?php $__errorArgs = ['reservation_time'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="reservation_time" type="time" min="<?php echo e(config('reservation.open_time')); ?>" max="<?php echo e(config('reservation.last_reservation_time')); ?>" name="reservation_time" value="<?php echo e(old('reservation_time')); ?>" required>
              <div class="form-text">Jam reservasi tersedia pukul <?php echo e(config('reservation.open_time')); ?>–<?php echo e(config('reservation.last_reservation_time')); ?> WIB.</div>
              <?php $__errorArgs = ['reservation_time'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
          </div>

          <fieldset class="mt-4">
            <legend class="form-label float-none">Pilihan Area</legend>
            <div class="row g-3">
              <?php $__currentLoopData = config('reservation.areas'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <div class="col-md-4">
                <label class="area-option">
                  <input type="radio" name="area" value="<?php echo e($value); ?>" <?php if(old('area','lesehan') === $value): echo 'checked'; endif; ?>>
                  <span class="area-card"><?php echo e($value === 'indoor' ? '🪑' : ($value === 'outdoor' ? '⛺' : '⌂')); ?> <?php echo e($label); ?></span>
                </label>
              </div>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php $__errorArgs = ['area'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
          </fieldset>

          <div class="mt-4">
            <label class="form-label" for="table_capacity">Pilihan Kapasitas Meja</label>
            <select class="form-select <?php $__errorArgs = ['table_capacity'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="table_capacity" name="table_capacity" required>
              <?php $__currentLoopData = config('reservation.capacities'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $capacity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($capacity); ?>" <?php if((int) old('table_capacity',6) === $capacity): echo 'selected'; endif; ?>>Meja <?php echo e($capacity); ?> Orang</option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <?php $__errorArgs = ['table_capacity'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
          </div>

          <div class="mt-4">
            <label class="form-label" for="notes">Catatan Tambahan <span class="text-muted-cn fw-normal">(opsional)</span></label>
            <textarea class="form-control <?php $__errorArgs = ['notes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="notes" name="notes" rows="3" placeholder="Misal: dekat kolam ikan, butuh kursi bayi, atau pesan menu lebih awal..."><?php echo e(old('notes')); ?></textarea>
            <?php $__errorArgs = ['notes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
          </div>

          <hr class="my-5">
          <h2 class="h4">Informasi Pembayaran DP</h2>
          <p class="text-muted-cn">Pelanggan diwajibkan membayar uang muka (DP) minimal <strong class="text-dark">Rp<?php echo e(number_format(config('reservation.dp_amount'),0,',','.')); ?></strong> untuk mengonfirmasi ketersediaan meja. Pembayaran dapat dilakukan melalui QRIS atau transfer bank berikut:</p>
          <div class="dp-panel">
            <div class="row g-3">
              <div class="col-md-5">
                <div class="bank-card text-center h-100">
                  <strong class="small">QRIS Restoran Cipta Nuansa</strong>
                  <img src="<?php echo e(asset('images/qris-contoh.svg')); ?>" alt="Ilustrasi QRIS Restoran Cipta Nuansa" class="img-fluid my-2" style="max-width:170px">
                  <div class="small text-muted-cn">NMID: ID1020260088412</div>
                </div>
              </div>
              <div class="col-md-7 d-flex flex-column gap-3">
                <div class="bank-card d-flex justify-content-between align-items-center gap-3">
                  <div><div class="small text-muted-cn">Bank Mandiri</div><strong class="fs-5">133-00-1284902-1</strong><div class="small text-muted-cn">a.n. Restoran Cipta Nuansa</div></div>
                  <button type="button" class="btn btn-link fw-bold text-decoration-none" data-copy="1330012849021">Salin</button>
                </div>
                <div class="bank-card d-flex justify-content-between align-items-center gap-3">
                  <div><div class="small text-muted-cn">Bank BCA</div><strong class="fs-5">472-091-8834</strong><div class="small text-muted-cn">a.n. Restoran Cipta Nuansa</div></div>
                  <button type="button" class="btn btn-link fw-bold text-decoration-none" data-copy="4720918834">Salin</button>
                </div>
              </div>
            </div>
          </div>

          <hr class="my-5">
          <h2 class="h4">Upload Bukti Pembayaran</h2>
          <label class="form-label mt-2" for="proof_image">Upload Bukti Transfer</label>
          <label class="dropzone" for="proof_image">
            <div class="fs-3 mb-1">☁</div>
            <span data-dropzone-label="proof_image">Klik untuk mengunggah foto/screenshot bukti transfer (JPG, PNG, maks. 2MB)</span>
          </label>
          <input class="visually-hidden" id="proof_image" type="file" name="proof_image" accept=".jpg,.jpeg,.png,image/jpeg,image/png" data-dropzone required>
          <?php $__errorArgs = ['proof_image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

          <div class="row g-3 mt-3">
            <div class="col-md-6">
              <label class="form-label" for="sender_name">Nama Pengirim</label>
              <input class="form-control <?php $__errorArgs = ['sender_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="sender_name" name="sender_name" value="<?php echo e(old('sender_name')); ?>" placeholder="Nama sesuai rekening pengirim" required>
              <?php $__errorArgs = ['sender_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div class="col-md-6">
              <label class="form-label" for="amount">Nominal Transfer (Rp)</label>
              <input class="form-control <?php $__errorArgs = ['amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="amount" type="number" min="<?php echo e(config('reservation.dp_amount')); ?>" step="1000" name="amount" value="<?php echo e(old('amount', config('reservation.dp_amount'))); ?>" required>
              <?php $__errorArgs = ['amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
          </div>

          <button type="submit" class="btn btn-brown w-100 mt-4 py-3">▷ Kirim Reservasi</button>
        </form>
      </div>

      <aside class="col-lg-4 d-flex flex-column gap-4">
        <img src="<?php echo e(asset('images/suasana-1.jpg')); ?>" alt="Foto suasana pendopo" class="w-100 border" style="border-radius:28px;min-height:220px;object-fit:cover">
        <img src="<?php echo e(asset('images/suasana-2.jpg')); ?>" alt="Foto kebersamaan saat makan bersama" class="w-100 border" style="border-radius:28px;min-height:220px;object-fit:cover">
        <?php echo $__env->make('partials.info-restoran', ['showEstimate'=>true], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <div class="note-green">ⓘ&nbsp; Reservasi akan diproses setelah admin memverifikasi pembayaran DP. Mohon pastikan data yang Anda masukkan sudah benar.</div>
      </aside>
    </div>
  </div>
</section>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('footer'); ?><?php echo $__env->make('partials.footer', ['variant'=>'simple'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\cipta-nuansa-reservasi\resources\views/reservations/create.blade.php ENDPATH**/ ?>