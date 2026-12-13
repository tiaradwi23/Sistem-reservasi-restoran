@extends('layouts.admin')
@section('title','Kelola Menu')
@section('subtitle','Kelola daftar makanan dan minuman yang tersedia di Restoran Cipta Nuansa.')
@section('content')
<form method="GET" action="{{ route('admin.menus.index') }}" class="card-cn p-4 mb-4">
  <div class="d-flex flex-column flex-lg-row justify-content-between gap-3">
    <a href="{{ route('admin.menus.create') }}" class="btn btn-brown align-self-start">＋ Tambah Menu</a>
    <div class="search-box" style="min-width:min(420px,100%)">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
      <input class="form-control" type="search" name="search" value="{{ request('search') }}" placeholder="Cari nama menu atau hidangan..." aria-label="Cari menu">
      @if (request('category'))<input type="hidden" name="category" value="{{ request('category') }}">@endif
    </div>
  </div>
  <hr>
  <div class="d-flex flex-wrap gap-2">
    <a class="pill-filter {{ !request('category') ? 'active' : '' }}" href="{{ route('admin.menus.index', array_filter(['search'=>request('search')])) }}">▦ Semua</a>
    @foreach ($categories as $category)
      <a class="pill-filter {{ request('category') === $category->slug ? 'active' : '' }}" href="{{ route('admin.menus.index', array_filter(['category'=>$category->slug,'search'=>request('search')])) }}">{{ $category->name === 'Paket Keluarga' ? 'Paket' : $category->name }}</a>
    @endforeach
  </div>
</form>

<section class="card-cn p-4">
  <div class="d-flex justify-content-between align-items-center gap-3 mb-2">
    <h2 class="h4 mb-0">Daftar Menu Restoran</h2>
    <span class="small text-muted-cn">Menampilkan {{ $menus->total() }} menu</span>
  </div>
  <div class="table-responsive">
    <table class="table table-cn align-middle">
      <thead><tr><th>Foto Menu</th><th>Nama Menu</th><th>Kategori</th><th>Harga</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
      <tbody>
      @forelse ($menus as $menu)
        <tr>
          <td><img class="thumb" src="{{ $menu->image_url }}" alt="{{ $menu->name }}"></td>
          <td><strong>{{ $menu->name }}</strong><div class="small text-muted-cn">{{ $menu->badge_label ?? ($menu->is_featured ? 'Menu Favorit' : $menu->category->description) }}</div></td>
          <td>{{ $menu->category->name === 'Paket Keluarga' ? 'Paket' : $menu->category->name }}</td>
          <td class="fw-semibold">{{ $menu->formatted_price }}</td>
          <td><span class="badge-soft {{ $menu->status === 'tersedia' ? 'badge-green' : 'badge-pink' }}">{{ $menu->status_label }}</span></td>
          <td class="text-end text-nowrap">
            <a class="btn-pill btn-detail" href="{{ route('admin.menus.show',$menu) }}">Detail</a>
            <a class="btn-pill btn-edit" href="{{ route('admin.menus.edit',$menu) }}">Edit</a>
            <form method="POST" action="{{ route('admin.menus.destroy',$menu) }}" class="d-inline" data-confirm="Menu {{ $menu->name }} akan dihapus dari daftar menu dan tidak dapat dikembalikan." data-confirm-title="Hapus Menu?" data-confirm-button="Ya, Hapus Menu" data-confirm-variant="danger">
              @csrf @method('DELETE')
              <button class="btn-pill btn-delete border-0" type="submit">Hapus</button>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="6" class="text-center text-muted-cn py-5">Menu tidak ditemukan.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
  <div class="mt-3">{{ $menus->links() }}</div>
</section>
@endsection
