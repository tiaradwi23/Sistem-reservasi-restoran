<div class="card-cn p-4">
  <h2 class="h4 mb-4">Informasi Restoran</h2>
  <div class="info-row"><span class="info-icon">◷</span><div><strong>Jam Operasional</strong><div class="text-muted-cn small">Setiap Hari • 10:00 – 22:00 WIB</div></div></div>
  <?php if(($showAddress ?? true)): ?>
  <div class="info-row"><span class="info-icon">⌖</span><div><strong>Alamat Restoran</strong><div class="text-muted-cn small">Jl. Raya Nuansa Asri No. 88, Bogor, Jawa Barat 16143</div></div></div>
  <?php endif; ?>
  <div class="info-row"><span class="info-icon">☎</span><div><strong>Nomor Telepon</strong><div class="text-muted-cn small">(0251) 832-4567</div></div></div>
  <?php if(($showEstimate ?? false)): ?>
  <div class="info-row mb-0"><span class="info-icon green">⛨</span><div><strong>Estimasi Verifikasi Pembayaran</strong><div class="text-muted-cn small">15–30 menit pada jam operasional. Reservasi akan dikonfirmasi oleh admin setelah pembayaran DP diverifikasi.</div></div></div>
  <?php endif; ?>
</div>
<?php /**PATH C:\laragon\www\cipta-nuansa-reservasi\resources\views/partials/info-restoran.blade.php ENDPATH**/ ?>