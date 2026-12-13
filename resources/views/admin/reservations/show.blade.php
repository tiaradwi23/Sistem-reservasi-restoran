@extends('layouts.admin')
@section('title','Detail Reservasi')
@section('subtitle','Kelola data reservasi pelanggan Restoran Cipta Nuansa.')
@section('content')
<div class="row g-4 align-items-start">
  <div class="col-xl-8">
    <article class="card-cn p-4 p-md-5 mb-4">
      <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 border-bottom pb-3 mb-4">
        <div><div class="eyebrow text-muted-cn">Detail Pemesanan Meja</div><h2 class="h3 mt-1 mb-0" style="color:var(--brown)">{{ $reservation->code }}</h2></div>
        <span class="badge-soft {{ $reservation->status_badge_class }}">{{ $reservation->status_label }}</span>
      </div>
      <div class="row g-3 detail-grid">
        @foreach ([
          ['Nama Pelanggan',$reservation->customer_name],['Email',$reservation->email],
          ['Nomor Handphone',$reservation->phone],['Tanggal Reservasi',$reservation->formatted_date],
          ['Jam Reservasi',$reservation->formatted_time.' WIB'],['Jumlah Pengunjung',$reservation->guest_count.' Orang'],
          ['Area yang Dipilih',$reservation->area_detail_label],['Kapasitas Meja','Meja '.$reservation->table_capacity.' Orang'],
        ] as [$label,$value])
        <div class="col-sm-6"><div class="detail-box"><div class="label">{{ $label }}</div><div class="value">{{ $value }}</div></div></div>
        @endforeach
        <div class="col-12"><div class="detail-box"><div class="label">Catatan Tambahan</div><div>{{ $reservation->notes ?: '—' }}</div></div></div>
      </div>
    </article>

    <article class="card-cn p-4 p-md-5">
      <h2 class="h4 mb-3">Pembayaran DP</h2>
      @if ($reservation->payment)
        <div class="row g-4 align-items-start">
          <div class="col-md-6">
            <a class="payment-proof" href="{{ $reservation->payment->proof_url }}" target="_blank" rel="noopener">
              <img src="{{ $reservation->payment->proof_url }}" alt="Bukti pembayaran DP {{ $reservation->code }}">
            </a>
            <div class="small text-muted-cn mt-2">Klik gambar untuk membuka bukti pembayaran ukuran penuh.</div>
          </div>
          <div class="col-md-6 payment-summary">
            <div class="detail-box"><div class="label">Nama Pengirim</div><div class="value">{{ $reservation->payment->sender_name }}</div></div>
            <div class="detail-box"><div class="label">Nominal Transfer</div><div class="value">{{ $reservation->payment->formatted_amount }}</div></div>
            <div class="detail-box flex-row justify-content-between align-items-center gap-3"><span>Status DP</span><span class="badge-soft {{ $reservation->payment->status_badge_class }}">{{ $reservation->payment->status_label }}</span></div>
            @if ($reservation->payment->verified_at)
              <div class="small text-muted-cn">Diverifikasi {{ $reservation->payment->verified_at->locale('id')->translatedFormat('d M Y, H:i') }} WIB oleh {{ $reservation->payment->verifier?->name ?? 'admin' }}.</div>
            @endif
            @if ($reservation->payment->rejection_note)
              <div class="alert alert-danger mt-3 mb-0">Catatan penolakan: {{ $reservation->payment->rejection_note }}</div>
            @endif
          </div>
        </div>

        @if ($reservation->status === 'menunggu_verifikasi' && $reservation->payment->status === 'menunggu_verifikasi')
          <div class="verification-actions">
            <section class="action-panel">
              <h3 class="h5 mb-2">Setujui Pembayaran</h3>
              <p class="text-muted-cn small mb-3">Status DP akan menjadi Lunas DP dan reservasi otomatis Dikonfirmasi.</p>
              <form method="POST" action="{{ route('admin.reservations.approve-payment',$reservation) }}" data-confirm="Pembayaran DP reservasi {{ $reservation->code }} akan dinyatakan lunas dan status reservasi berubah menjadi Dikonfirmasi." data-confirm-title="Setujui Pembayaran DP?" data-confirm-button="Ya, Setujui & Konfirmasi" data-confirm-variant="success">
                @csrf
                <button class="btn btn-brown w-100" type="submit">✔ Setujui DP &amp; Konfirmasi</button>
              </form>
            </section>

            <section class="action-panel">
              <h3 class="h5 mb-2">Tolak Pembayaran</h3>
              <p class="text-muted-cn small mb-3">Reservasi akan Dibatalkan. Alasan penolakan dapat dilihat oleh pelanggan.</p>
              <form method="POST" action="{{ route('admin.reservations.reject-payment',$reservation) }}" data-confirm="Pembayaran DP reservasi {{ $reservation->code }} akan ditolak dan reservasi dibatalkan. Alasan penolakan yang Anda tulis akan ditampilkan kepada pelanggan." data-confirm-title="Tolak Pembayaran DP?" data-confirm-button="Ya, Tolak & Batalkan" data-confirm-variant="danger">
                @csrf
                <label class="form-label" for="rejection_note">Alasan Penolakan (opsional)</label>
                <input class="form-control" id="rejection_note" name="rejection_note" placeholder="Contoh: nominal transfer tidak sesuai">
                <button class="btn btn-outline-danger rounded-4 w-100 mt-3" type="submit">Tolak Pembayaran</button>
              </form>
            </section>
          </div>
        @endif
      @else
        <p class="text-muted-cn mb-0">Belum ada data pembayaran untuk reservasi ini.</p>
      @endif
    </article>
  </div>

  <aside class="col-xl-4 d-flex flex-column gap-4 admin-detail-aside">
    @if ($qrDataUri)
    <section class="qr-panel">
      <div class="fw-bold mb-3" style="color:var(--green)">✔ QR Code Check-In</div>
      <img class="qr" src="{{ $qrDataUri }}" alt="QR Code check-in reservasi {{ $reservation->code }}">
      <p class="text-muted-cn small mt-3 mb-0">QR Code yang sama ditampilkan kepada pelanggan pada halaman Status Reservasi.</p>
    </section>
    @else
    <section class="card-cn p-4 text-center">
      <h2 class="h5">QR Code Check-In</h2>
      <p class="text-muted-cn small mb-0">QR Code tersedia setelah pembayaran DP disetujui dan reservasi Dikonfirmasi.</p>
    </section>
    @endif

    <section class="card-cn p-4">
      <h2 class="h5 mb-3">Ubah Status Reservasi</h2>
      @php
        $options = match($reservation->status) {
          'menunggu_verifikasi' => ['dibatalkan'=>'Dibatalkan'],
          'dikonfirmasi' => ['selesai'=>'Selesai','dibatalkan'=>'Dibatalkan'],
          default => [],
        };
      @endphp
      @if ($options)
      <form method="POST" action="{{ route('admin.reservations.update-status',$reservation) }}">
        @csrf @method('PATCH')
        <label class="form-label" for="status">Status Baru</label>
        <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
          @foreach ($options as $value=>$label)<option value="{{ $value }}">{{ $label }}</option>@endforeach
        </select>
        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
        <button class="btn btn-brown w-100 mt-3" type="submit">Simpan Status</button>
      </form>
      @else
        <p class="text-muted-cn small mb-0">Reservasi berstatus {{ $reservation->status_label }} tidak dapat diubah lagi.</p>
      @endif
      <a href="{{ route('admin.reservations.index') }}" class="btn btn-cream w-100 mt-3">Kembali ke Daftar Reservasi</a>
    </section>
  </aside>
</div>
@endsection
