@extends('layouts.app')
@section('title','Reservasi Meja')
@section('content')
<section class="hero text-center">
  <div class="container">
    <span class="badge-soft badge-green mb-3">▦ Pemesanan Meja Online</span>
    <h1>Reservasi Meja</h1>
    <p class="text-muted-cn mx-auto mt-3" style="max-width:44rem">Isi data reservasi Anda untuk menikmati pengalaman bersantap yang nyaman di Restoran Cipta Nuansa.</p>
  </div>
</section>

<section class="section pt-4">
  <div class="container">
    @include('partials.alerts')
    <div class="row g-4 align-items-start">
      <div class="col-lg-8">
        <form method="POST" action="{{ route('reservations.store') }}" enctype="multipart/form-data" class="card-cn p-4 p-md-5" novalidate>
          @csrf
          <h2 class="h4">Formulir Data Reservasi</h2>
          <p class="text-muted-cn border-bottom pb-3">Lengkapi data diri dan preferensi tempat duduk Anda.</p>

          <div class="row g-3 mt-1">
            <div class="col-md-6">
              <label class="form-label" for="customer_name">Nama Lengkap</label>
              <input class="form-control @error('customer_name') is-invalid @enderror" id="customer_name" name="customer_name" value="{{ old('customer_name', auth()->user()->name) }}" placeholder="Contoh: Ratna Sari" required>
              @error('customer_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
              <label class="form-label" for="email">Email</label>
              <input class="form-control @error('email') is-invalid @enderror" id="email" type="email" name="email" value="{{ old('email', auth()->user()->email) }}" placeholder="nama@email.id" required>
              @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
              <label class="form-label" for="phone">Nomor Handphone</label>
              <input class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', auth()->user()->phone) }}" placeholder="0812-xxxx-xxxx" required>
              @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
              <label class="form-label" for="guest_count">Jumlah Pengunjung</label>
              <input class="form-control @error('guest_count') is-invalid @enderror" id="guest_count" type="number" min="1" max="50" name="guest_count" value="{{ old('guest_count') }}" placeholder="Contoh: 6" required>
              @error('guest_count')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
              <label class="form-label" for="reservation_date">Tanggal Reservasi</label>
              <input class="form-control @error('reservation_date') is-invalid @enderror" id="reservation_date" type="date" min="{{ today()->toDateString() }}" name="reservation_date" value="{{ old('reservation_date') }}" required>
              @error('reservation_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
              <label class="form-label" for="reservation_time">Jam Reservasi</label>
              <input class="form-control @error('reservation_time') is-invalid @enderror" id="reservation_time" type="time" min="{{ config('reservation.open_time') }}" max="{{ config('reservation.last_reservation_time') }}" name="reservation_time" value="{{ old('reservation_time') }}" required>
              <div class="form-text">Jam reservasi tersedia pukul {{ config('reservation.open_time') }}–{{ config('reservation.last_reservation_time') }} WIB.</div>
              @error('reservation_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
          </div>

          <fieldset class="mt-4">
            <legend class="form-label float-none">Pilihan Area</legend>
            <div class="row g-3">
              @foreach (config('reservation.areas') as $value => $label)
              <div class="col-md-4">
                <label class="area-option">
                  <input type="radio" name="area" value="{{ $value }}" @checked(old('area','lesehan') === $value)>
                  <span class="area-card">{{ $value === 'indoor' ? '🪑' : ($value === 'outdoor' ? '⛺' : '⌂') }} {{ $label }}</span>
                </label>
              </div>
              @endforeach
            </div>
            @error('area')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </fieldset>

          <div class="mt-4">
            <label class="form-label" for="table_capacity">Pilihan Kapasitas Meja</label>
            <select class="form-select @error('table_capacity') is-invalid @enderror" id="table_capacity" name="table_capacity" required>
              @foreach (config('reservation.capacities') as $capacity)
                <option value="{{ $capacity }}" @selected((int) old('table_capacity',6) === $capacity)>Meja {{ $capacity }} Orang</option>
              @endforeach
            </select>
            @error('table_capacity')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>

          <div class="mt-4">
            <label class="form-label" for="notes">Catatan Tambahan <span class="text-muted-cn fw-normal">(opsional)</span></label>
            <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3" placeholder="Misal: dekat kolam ikan, butuh kursi bayi, atau pesan menu lebih awal...">{{ old('notes') }}</textarea>
            @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>

          <hr class="my-5">
          <h2 class="h4">Informasi Pembayaran DP</h2>
          <p class="text-muted-cn">Pelanggan diwajibkan membayar uang muka (DP) minimal <strong class="text-dark">Rp{{ number_format(config('reservation.dp_amount'),0,',','.') }}</strong> untuk mengonfirmasi ketersediaan meja. Pembayaran dapat dilakukan melalui QRIS atau transfer bank berikut:</p>
          <div class="dp-panel">
            <div class="row g-3">
              <div class="col-md-5">
                <div class="bank-card text-center h-100">
                  <strong class="small">QRIS Restoran Cipta Nuansa</strong>
                  <img src="{{ asset('images/qris-contoh.svg') }}" alt="Ilustrasi QRIS Restoran Cipta Nuansa" class="img-fluid my-2" style="max-width:170px">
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
          @error('proof_image')<div class="invalid-feedback">{{ $message }}</div>@enderror

          <div class="row g-3 mt-3">
            <div class="col-md-6">
              <label class="form-label" for="sender_name">Nama Pengirim</label>
              <input class="form-control @error('sender_name') is-invalid @enderror" id="sender_name" name="sender_name" value="{{ old('sender_name') }}" placeholder="Nama sesuai rekening pengirim" required>
              @error('sender_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
              <label class="form-label" for="amount">Nominal Transfer (Rp)</label>
              <input class="form-control @error('amount') is-invalid @enderror" id="amount" type="number" min="{{ config('reservation.dp_amount') }}" step="1000" name="amount" value="{{ old('amount', config('reservation.dp_amount')) }}" required>
              @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
          </div>

          <button type="submit" class="btn btn-brown w-100 mt-4 py-3">▷ Kirim Reservasi</button>
        </form>
      </div>

      <aside class="col-lg-4 d-flex flex-column gap-4">
        <img src="{{ asset('images/suasana-1.jpg') }}" alt="Foto suasana pendopo" class="w-100 border" style="border-radius:28px;min-height:220px;object-fit:cover">
        <img src="{{ asset('images/suasana-2.jpg') }}" alt="Foto kebersamaan saat makan bersama" class="w-100 border" style="border-radius:28px;min-height:220px;object-fit:cover">
        @include('partials.info-restoran', ['showEstimate'=>true])
        <div class="note-green">ⓘ&nbsp; Reservasi akan diproses setelah admin memverifikasi pembayaran DP. Mohon pastikan data yang Anda masukkan sudah benar.</div>
      </aside>
    </div>
  </div>
</section>
@endsection
@section('footer')@include('partials.footer', ['variant'=>'simple'])@endsection
