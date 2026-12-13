@extends('layouts.admin')
@section('title','Detail Menu')
@section('subtitle','Kelola daftar makanan dan minuman yang tersedia di Restoran Cipta Nuansa.')
@section('content')
<section class="card-cn overflow-hidden" style="max-width:900px">
  <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" class="w-100" style="height:340px;object-fit:cover">
  <div class="p-4 p-md-5">
    <div class="d-flex flex-wrap gap-2 mb-3">
      <span class="badge-soft {{ $menu->category->badge_class }}">{{ $menu->category->name }}</span>
      @if ($menu->badge_label)<span class="badge-soft badge-brown">{{ $menu->badge_label }}</span>@endif
      <span class="badge-soft {{ $menu->status === 'tersedia' ? 'badge-green' : 'badge-pink' }}">{{ $menu->status_label }}</span>
      @if ($menu->is_featured)<span class="badge-soft badge-cream">Menu Favorit Beranda</span>@endif
    </div>
    <h2>{{ $menu->name }}</h2>
    <p class="text-muted-cn">{{ $menu->description }}</p>
    <div class="fs-4 fw-bold" style="color:var(--brown)">{{ $menu->formatted_price }}</div>
    <div class="d-flex flex-wrap gap-3 mt-4">
      <a class="btn btn-brown" href="{{ route('admin.menus.edit',$menu) }}">Edit Menu</a>
      <a class="btn btn-cream" href="{{ route('admin.menus.index') }}">Kembali ke Daftar Menu</a>
    </div>
  </div>
</section>
@endsection
