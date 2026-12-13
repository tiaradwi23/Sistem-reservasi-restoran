@extends('layouts.admin')
@section('title','Dashboard')
@section('content')
<section class="card-cn p-4 p-md-5 mb-4">
  <span class="badge-soft badge-green mb-3">♧ Suasana Lesehan Keluarga</span>
  <h2 class="h3" style="max-width:36rem">Selamat Bertugas, {{ explode(' ', auth()->user()->name)[0] }}! Pantau Reservasi &amp; Layanan Hari Ini</h2>
  <p class="text-muted-cn mb-0" style="max-width:44rem">Terdapat {{ $stats['waiting'] }} pembayaran DP yang menunggu verifikasi dan {{ $stats['today_reservations'] }} jadwal reservasi aktif untuk area pendopo indoor maupun taman outdoor.</p>
</section>

<div class="row g-4 mb-4">
  <div class="col-md-6 col-xl-3"><div class="stat-card d-flex justify-content-between"><div><div class="text-muted-cn small">Total Reservasi</div><div class="num">{{ number_format($stats['total_reservations'],0,',','.') }}</div><div class="small text-muted-cn">Seluruh reservasi tercatat</div></div><span class="stat-icon icon-peach">▦</span></div></div>
  <div class="col-md-6 col-xl-3"><div class="stat-card d-flex justify-content-between"><div><div class="text-muted-cn small">Reservasi Hari Ini</div><div class="num">{{ $stats['today_reservations'] }}</div><div class="small text-muted-cn">{{ $stats['today_guests'] }} total tamu terdaftar</div></div><span class="stat-icon icon-green">▦</span></div></div>
  <div class="col-md-6 col-xl-3"><div class="stat-card d-flex justify-content-between"><div><div class="text-muted-cn small">Menunggu Verifikasi DP</div><div class="num">{{ $stats['waiting'] }}</div><div class="small" style="color:#8A6D1F">Perlu konfirmasi segera</div></div><span class="stat-icon icon-cream">▤</span></div></div>
  <div class="col-md-6 col-xl-3"><div class="stat-card d-flex justify-content-between"><div><div class="text-muted-cn small">Total Menu</div><div class="num">{{ $stats['total_menus'] }}</div><div class="small text-muted-cn">{{ $stats['food_menus'] }} makanan &amp; {{ $stats['drink_menus'] }} minuman</div></div><span class="stat-icon icon-cream">⚔</span></div></div>
</div>

<div class="row g-4">
  <div class="col-xl-8">
    <section class="card-cn p-4 mb-4">
      <div class="d-flex flex-wrap justify-content-between gap-2">
        <div><h2 class="h4 mb-1">Grafik Reservasi Bulanan</h2><p class="text-muted-cn small mb-0">Jumlah reservasi pelanggan sepanjang tahun {{ now()->year }}</p></div>
        <span class="badge-soft badge-cream">● Total Reservasi / Bulan</span>
      </div>
      @php $max = max(1, $monthly->max()); $months=['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des']; @endphp
      <div class="bar-chart" role="img" aria-label="Grafik batang reservasi bulanan tahun {{ now()->year }}">
        @foreach ($monthly as $i => $value)
          <div class="bar-col">
            <span class="small fw-bold">{{ $value > 0 ? $value : '' }}</span>
            <div class="bar {{ $i + 1 === now()->month ? 'current' : '' }}" style="height:{{ max(3, round($value / $max * 130)) }}px" title="{{ $months[$i] }}: {{ $value }} reservasi"></div>
            <span class="bar-label">{{ $months[$i] }}</span>
          </div>
        @endforeach
      </div>
    </section>

    <section class="card-cn p-4">
      <div class="d-flex justify-content-between align-items-start gap-3 mb-2">
        <div><h2 class="h4 mb-1">Reservasi Terbaru</h2><p class="text-muted-cn small">Daftar permintaan reservasi dan status verifikasi terbaru</p></div>
        <a class="btn btn-cream rounded-pill py-2" href="{{ route('admin.reservations.index') }}">Lihat Semua →</a>
      </div>
      <div class="table-responsive">
        <table class="table table-cn align-middle">
          <thead><tr><th>Kode Reservasi</th><th>Nama Pelanggan</th><th>Tanggal Reservasi</th><th>Jumlah Pengunjung</th><th>Status Reservasi</th></tr></thead>
          <tbody>
          @forelse ($recentReservations as $reservation)
            <tr>
              <td><a class="fw-bold" href="{{ route('admin.reservations.show',$reservation) }}">{{ $reservation->code }}</a></td>
              <td>{{ $reservation->customer_name }}</td>
              <td>{{ $reservation->formatted_date }}, {{ $reservation->formatted_time }}</td>
              <td>{{ $reservation->guest_count }} Orang</td>
              <td><span class="badge-soft {{ $reservation->status_badge_class }}">{{ $reservation->status_label }}</span></td>
            </tr>
          @empty
            <tr><td colspan="5" class="text-center text-muted-cn py-4">Belum ada reservasi.</td></tr>
          @endforelse
          </tbody>
        </table>
      </div>
    </section>
  </div>

  <div class="col-xl-4">
    <section class="card-cn p-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h4 mb-0">🔔 Notifikasi</h2>
        <span class="badge-soft badge-peach">{{ $notifications->count() }} Baru</span>
      </div>
      @forelse ($notifications as $reservation)
        <a class="notif-item d-block text-dark" href="{{ route('admin.reservations.show',$reservation) }}">
          <strong>{{ $reservation->status === 'menunggu_verifikasi' ? 'DP Belum Diverifikasi' : 'Reservasi Hari Ini' }}</strong>
          <div class="small text-muted-cn mt-1">
            {{ $reservation->customer_name }} memesan area {{ $reservation->area_label }} untuk {{ $reservation->guest_count }} orang pukul {{ $reservation->formatted_time }} WIB ({{ $reservation->code }}).
          </div>
          <div class="small text-muted-cn mt-1">{{ $reservation->created_at->locale('id')->diffForHumans() }}</div>
        </a>
      @empty
        <p class="text-muted-cn mb-0">Tidak ada notifikasi baru. Semua reservasi sudah tertangani.</p>
      @endforelse
    </section>
  </div>
</div>
@endsection
