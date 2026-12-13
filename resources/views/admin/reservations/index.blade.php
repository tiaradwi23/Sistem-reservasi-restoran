@extends('layouts.admin')
@section('title','Kelola Reservasi')
@section('subtitle','Kelola data reservasi pelanggan Restoran Cipta Nuansa.')
@section('content')
<section class="card-cn p-4 p-md-5 mb-4">
  <span class="badge-soft badge-green mb-3">⌂ Area Indoor • Outdoor • Lesehan</span>
  <h2 class="h3" style="max-width:34rem">Pantau Antrean Reservasi &amp; Verifikasi Pembayaran DP</h2>
  <p class="text-muted-cn mb-0" style="max-width:44rem">Periksa bukti transfer uang muka pelanggan, tetapkan area tempat duduk, dan terbitkan QR Code konfirmasi reservasi dengan cepat.</p>
</section>

<div class="row g-4 mb-4">
  <div class="col-md-6 col-xl-3"><div class="stat-card d-flex justify-content-between"><div><div class="text-muted-cn small">Total Reservasi Hari Ini</div><div class="num">{{ $stats['today'] }}</div><div class="small text-muted-cn">{{ now()->locale('id')->translatedFormat('l, d M Y') }}</div></div><span class="stat-icon icon-peach">▦</span></div></div>
  <div class="col-md-6 col-xl-3"><div class="stat-card d-flex justify-content-between"><div><div class="text-muted-cn small">Menunggu Verifikasi</div><div class="num" style="color:var(--brown)">{{ $stats['waiting'] }}</div><div class="small text-muted-cn">Butuh pengecekan DP</div></div><span class="stat-icon icon-cream">⏳</span></div></div>
  <div class="col-md-6 col-xl-3"><div class="stat-card d-flex justify-content-between"><div><div class="text-muted-cn small">Reservasi Dikonfirmasi</div><div class="num" style="color:var(--green)">{{ $stats['confirmed'] }}</div><div class="small text-muted-cn">Siap disambut</div></div><span class="stat-icon icon-green">✔</span></div></div>
  <div class="col-md-6 col-xl-3"><div class="stat-card d-flex justify-content-between"><div><div class="text-muted-cn small">Reservasi Selesai</div><div class="num" style="color:#1D4E6B">{{ $stats['completed'] }}</div><div class="small text-muted-cn">Kunjungan tuntas</div></div><span class="stat-icon icon-blue">✔</span></div></div>
</div>

<form method="GET" action="{{ route('admin.reservations.index') }}" class="card-cn p-4 mb-4">
  <div class="d-flex flex-column flex-lg-row gap-3">
    <div class="search-box flex-grow-1">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
      <input class="form-control" type="search" name="search" value="{{ request('search') }}" placeholder="Cari nama pelanggan atau kode reservasi..." aria-label="Cari reservasi">
    </div>
    <input class="form-control" type="date" name="date" value="{{ request('date') }}" aria-label="Filter tanggal" style="max-width:220px">
    @if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
    <button class="btn btn-brown" type="submit">↻ Refresh</button>
  </div>
  <div class="d-flex flex-wrap gap-2 mt-3">
    <a class="pill-filter {{ !request('status') ? 'active' : '' }}" href="{{ route('admin.reservations.index', array_filter(['search'=>request('search'),'date'=>request('date')])) }}">Semua</a>
    @foreach (['menunggu_verifikasi'=>'Menunggu Verifikasi','dikonfirmasi'=>'Dikonfirmasi','selesai'=>'Selesai','dibatalkan'=>'Dibatalkan'] as $value=>$label)
      <a class="pill-filter {{ request('status') === $value ? 'active' : '' }}" href="{{ route('admin.reservations.index', array_filter(['status'=>$value,'search'=>request('search'),'date'=>request('date')])) }}">{{ $label }}</a>
    @endforeach
  </div>
</form>

<section class="card-cn p-4">
  <div class="d-flex justify-content-between align-items-center gap-3 mb-2">
    <h2 class="h4 mb-0">Daftar Reservasi Pelanggan</h2>
    <span class="small text-muted-cn">Menampilkan {{ $reservations->total() }} reservasi</span>
  </div>
  <div class="table-responsive">
    <table class="table table-cn align-middle">
      <thead><tr><th>Kode Reservasi</th><th>Nama Pelanggan</th><th>Nomor Handphone</th><th>Tanggal</th><th>Jam</th><th>Area</th><th>Pengunjung</th><th>Status DP</th><th>Status Reservasi</th><th class="text-end">Aksi</th></tr></thead>
      <tbody>
      @forelse ($reservations as $reservation)
        <tr>
          <td><a class="fw-bold" href="{{ route('admin.reservations.show',$reservation) }}">{{ $reservation->code }}</a></td>
          <td>{{ $reservation->customer_name }}</td>
          <td>{{ $reservation->phone }}</td>
          <td>{{ $reservation->formatted_date }}</td>
          <td>{{ $reservation->formatted_time }}</td>
          <td>{{ $reservation->area_label }}</td>
          <td>{{ $reservation->guest_count }} Orang</td>
          <td><span class="badge-soft {{ $reservation->payment?->status_badge_class ?? 'badge-cream' }}">{{ $reservation->payment?->status_label ?? '—' }}</span></td>
          <td><span class="badge-soft {{ $reservation->status_badge_class }}">{{ $reservation->status_label }}</span></td>
          <td class="text-end text-nowrap">
            <a class="btn-pill btn-detail" href="{{ route('admin.reservations.show',$reservation) }}">Detail</a>
            @if ($reservation->status === 'menunggu_verifikasi')
              <a class="btn-pill btn-edit" href="{{ route('admin.reservations.show',$reservation) }}">Verifikasi</a>
            @endif
          </td>
        </tr>
      @empty
        <tr><td colspan="10" class="text-center text-muted-cn py-5">Reservasi tidak ditemukan.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
  <div class="mt-3">{{ $reservations->links() }}</div>
</section>
@endsection
