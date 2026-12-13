@extends('layouts.admin')
@section('title','Ganti Password')
@section('subtitle','Amankan akun admin dengan password yang hanya Anda ketahui.')
@section('content')
<section class="card-cn p-4 p-md-5" style="max-width:640px">
  <h2 class="h4">Ganti Password Admin</h2>
  <p class="text-muted-cn border-bottom pb-3">Masukkan password saat ini, lalu buat password baru minimal 8 karakter. Jangan gunakan lagi password bawaan setelah aplikasi online.</p>
  <form method="POST" action="{{ route('admin.password.update') }}" novalidate>
    @csrf
    @method('PUT')
    <div class="mb-3">
      <label class="form-label" for="current_password">Password Saat Ini</label>
      <input class="form-control @error('current_password') is-invalid @enderror" id="current_password" type="password" name="current_password" autocomplete="current-password" required>
      @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
      <label class="form-label" for="password">Password Baru</label>
      <input class="form-control @error('password') is-invalid @enderror" id="password" type="password" name="password" autocomplete="new-password" minlength="8" required>
      <div class="form-text">Minimal 8 karakter dan berbeda dari password saat ini.</div>
      @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-4">
      <label class="form-label" for="password_confirmation">Konfirmasi Password Baru</label>
      <input class="form-control" id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" minlength="8" required>
    </div>
    <div class="d-flex flex-wrap gap-3">
      <button class="btn btn-brown" type="submit">Simpan Password Baru</button>
      <a class="btn btn-cream" href="{{ route('admin.dashboard') }}">Kembali ke Dashboard</a>
    </div>
  </form>
</section>
@endsection
