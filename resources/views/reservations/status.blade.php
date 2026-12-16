@extends('layouts.app')
@section('title','Cek Status Reservasi')
@section('content')
<section class="hero text-center">
  <div class="container">
    <span class="badge-soft badge-green mb-3">▦ Lacak Pemesanan Akun Anda</span>
    <h1>Cek Status Reservasi</h1>
    <p class="text-muted-cn mt-3">Detail reservasi dari akun Anda ditampilkan langsung. Jika Anda memiliki beberapa reservasi, pilih salah satu untuk melihat detailnya.</p>
  </div>
</section>

<section class="section pt-4">
  <div class="container">
    @include('partials.alerts')
    @php($reservationCount = $ownReservations->count())

    @if ($reservationCount === 0 && ! $notFound)
      <div class="card-cn p-4 p-md-5 mx-auto mb-4 text-center" style="max-width:900px">
        <h2 class="h4 mb-2">Belum ada reservasi pada akun ini.</h2>
        <p class="text-muted-cn mb-0">Setelah Anda membuat reservasi, detail dan statusnya akan langsung tampil di halaman ini.</p>
      </div>
    @elseif ($reservationCount > 1 || $notFound)
      <form method="GET" action="{{ route('reservations.status') }}" class="card-cn p-4 mx-auto mb-4" style="max-width:900px">
        <label class="form-label" for="code">Kode Reservasi</label>
        <div class="d-flex flex-column flex-md-row gap-3">
          <input class="form-control flex-grow-1" id="code" name="code" value="{{ $code }}" placeholder="Masukkan kode reservasi Anda" required>
          <button class="btn btn-brown px-5" type="submit">⌕ Cari Reservasi</button>
        </div>
        <div class="mt-3 small">
          @if ($ownReservations->isNotEmpty())
            <span class="text-muted-cn me-2">{{ $reservationCount > 1 ? 'Pilih reservasi Anda:' : 'Reservasi Anda:' }}</span>
            @foreach ($ownReservations as $ownReservation)
              <a class="chip-code {{ $ownReservation->status_badge_class }}" href="{{ route('reservations.status',['code'=>$ownReservation->code]) }}">{{ $ownReservation->code }} • {{ $ownReservation->formatted_date }} ({{ $ownReservation->status_label }})</a>
            @endforeach
          @else
            <span class="text-muted-cn">Belum ada reservasi pada akun ini.</span>
          @endif
        </div>
      </form>
    @endif

    @if ($notFound)
      <div class="alert alert-warning border-0 shadow-sm mx-auto" style="max-width:900px">Kode reservasi <strong>{{ $code }}</strong> tidak ditemukan pada akun Anda. Pastikan kode tersebut berasal dari reservasi yang Anda buat dengan akun ini.</div>
    @endif

    @if ($reservation)
    <div class="row g-4 align-items-start">
      <div class="col-lg-8">
        <article class="card-cn p-4 p-md-5">
          <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 border-bottom pb-3 mb-4">
            <div><div class="eyebrow text-muted-cn">Detail Pemesanan Meja</div><h2 class="h3 mt-1 mb-0" style="color:var(--brown)">{{ $reservation->code }}</h2></div>
            <span class="badge-soft {{ $reservation->status_badge_class }}">{{ $reservation->status_label }}</span>
          </div>
          <div class="row g-3">
            <div class="col-md-7">
              <div class="row g-3 detail-grid">
                <div class="col-sm-6"><div class="detail-box"><div class="label">Nama Pelanggan</div><div class="value">{{ $reservation->customer_name }}</div></div></div>
                <div class="col-sm-6"><div class="detail-box"><div class="label">Tanggal Reservasi</div><div class="value">{{ $reservation->formatted_date }}</div></div></div>
                <div class="col-sm-6"><div class="detail-box"><div class="label">Jam Reservasi</div><div class="value">{{ $reservation->formatted_time }} WIB</div></div></div>
                <div class="col-sm-6"><div class="detail-box"><div class="label">Jumlah Pengunjung</div><div class="value">{{ $reservation->guest_count }} Orang</div></div></div>
                <div class="col-sm-6"><div class="detail-box"><div class="label">Area yang Dipilih</div><div class="value" style="color:var(--brown)">{{ $reservation->area_detail_label }}</div></div></div>
                <div class="col-sm-6"><div class="detail-box"><div class="label">Kapasitas Meja</div><div class="value">Meja {{ $reservation->table_capacity }} Orang</div></div></div>
                <div class="col-12"><div class="detail-box flex-row justify-content-between align-items-center gap-3"><span>Status Pembayaran DP</span><span class="badge-soft {{ $reservation->payment?->status_badge_class ?? 'badge-cream' }}">{{ $reservation->payment?->status_label ?? 'Belum Ada Pembayaran' }}</span></div></div>
                @if ($reservation->payment?->rejection_note)
                <div class="col-12"><div class="alert alert-danger mb-0">Catatan penolakan: {{ $reservation->payment->rejection_note }}</div></div>
                @endif
              </div>
            </div>
            <div class="col-md-5">
              @if ($qrDataUri)
              <div class="qr-panel">
                <div class="fw-bold mb-3" style="color:var(--green)">✔ QR Code Check-In</div>
                <img class="qr" src="{{ $qrDataUri }}" alt="QR Code check-in reservasi {{ $reservation->code }}">
                <p class="text-muted-cn small mt-3 mb-0">Tunjukkan QR Code ini kepada petugas penerima tamu saat Anda tiba di Restoran Cipta Nuansa.</p>
              </div>
              @else
              <div class="qr-panel d-flex flex-column justify-content-center">
                <div class="fw-bold mb-2">QR Code Check-In</div>
                <p class="text-muted-cn small mb-0">QR Code akan tersedia setelah pembayaran DP diverifikasi dan reservasi berstatus Dikonfirmasi.</p>
              </div>
              @endif
            </div>
          </div>
        </article>
      </div>
      <aside class="col-lg-4 d-flex flex-column gap-4">
        <img src="{{ asset('images/suasana-1.jpg') }}" alt="Foto suasana restoran" class="w-100 border" style="border-radius:28px;min-height:220px;object-fit:cover">
        <div class="card-cn p-4">
          <h2 class="h4 mb-4">Informasi Restoran</h2>
          <div class="info-row"><span class="info-icon">◷</span><div><strong>Jam Operasional</strong><div class="text-muted-cn small">Setiap Hari • 10:00 – 22:00 WIB</div></div></div>
          <div class="info-row"><span class="info-icon">☎</span><div><strong>Nomor Telepon</strong><div class="text-muted-cn small">(0251) 832-4567</div></div></div>
          <div class="info-row"><span class="info-icon">⌖</span><div><strong>Alamat Restoran</strong><div class="text-muted-cn small">Jl. Raya Nuansa Asri No. 88, Bogor, Jawa Barat</div></div></div>
          <div class="note-cream small">◉ Ingin mengubah jadwal reservasi? Silakan hubungi tim kami melalui nomor telepon restoran minimal 3 jam sebelum kedatangan.</div>
        </div>
      </aside>
    </div>
    @endif

    <div class="d-flex flex-wrap justify-content-center gap-3 mt-5">
      <a href="{{ route('home') }}" class="btn btn-outline-brown">⌂ Kembali ke Beranda</a>
      <a href="{{ route('reservations.create') }}" class="btn btn-brown">⊕ Buat Reservasi Baru</a>
    </div>
  </div>
</section>
@endsection
@section('footer')@include('partials.footer', ['variant'=>'simple'])@endsection
