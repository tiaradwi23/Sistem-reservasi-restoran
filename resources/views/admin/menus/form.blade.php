@extends('layouts.admin')
@section('title', $menu->exists ? 'Edit Menu' : 'Tambah Menu')
@section('subtitle','Kelola daftar makanan dan minuman yang tersedia di Restoran Cipta Nuansa.')
@section('content')
<section class="card-cn p-4 p-md-5" style="max-width:900px">
  <h2 class="h4">{{ $menu->exists ? 'Edit Menu' : 'Tambah Menu Baru' }}</h2>
  <p class="text-muted-cn border-bottom pb-3">Lengkapi data menu yang akan ditampilkan kepada pengunjung.</p>
  <form method="POST" action="{{ $menu->exists ? route('admin.menus.update',$menu) : route('admin.menus.store') }}" enctype="multipart/form-data" novalidate>
    @csrf
    @if ($menu->exists) @method('PUT') @endif
    <div class="row g-3">
      <div class="col-md-7">
        <label class="form-label" for="name">Nama Menu</label>
        <input class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name',$menu->name) }}" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="col-md-5">
        <label class="form-label" for="category_id">Kategori</label>
        <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id" required>
          <option value="">Pilih kategori</option>
          @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected((int) old('category_id',$menu->category_id) === $category->id)>{{ $category->name }}</option>
          @endforeach
        </select>
        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="col-12">
        <label class="form-label" for="description">Deskripsi</label>
        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description',$menu->description) }}</textarea>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="col-md-4">
        <label class="form-label" for="price">Harga (Rp)</label>
        <input class="form-control @error('price') is-invalid @enderror" id="price" type="number" min="0" step="1000" name="price" value="{{ old('price',$menu->price) }}" required>
        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="col-md-4">
        <label class="form-label" for="status">Status Menu</label>
        <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
          <option value="tersedia" @selected(old('status',$menu->status) === 'tersedia')>Tersedia</option>
          <option value="habis" @selected(old('status',$menu->status) === 'habis')>Habis</option>
        </select>
        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="col-md-4">
        <label class="form-label" for="badge">Label Menu</label>
        <select class="form-select @error('badge') is-invalid @enderror" id="badge" name="badge">
          <option value="">Tanpa label</option>
          <option value="best_seller" @selected(old('badge',$menu->badge) === 'best_seller')>Best Seller</option>
          <option value="menu_favorit" @selected(old('badge',$menu->badge) === 'menu_favorit')>Menu Favorit</option>
        </select>
        @error('badge')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="col-md-8">
        <label class="form-label" for="image">Gambar Menu</label>
        <input class="form-control @error('image') is-invalid @enderror" id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp,.svg,image/*">
        <div class="form-text">JPG, PNG, WebP, atau SVG. Maksimal 2MB. Kosongkan bila gambar tidak diganti.</div>
        @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
        @if ($menu->exists && $menu->image)
          <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" class="mt-3 border" style="width:220px;height:140px;object-fit:cover;border-radius:18px">
        @endif
      </div>
      <div class="col-md-4">
        <label class="form-label" for="sort_order">Urutan Tampil</label>
        <input class="form-control @error('sort_order') is-invalid @enderror" id="sort_order" type="number" min="0" name="sort_order" value="{{ old('sort_order',$menu->sort_order ?? 0) }}">
        @error('sort_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
        <div class="form-check mt-4">
          <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1" @checked(old('is_featured',$menu->is_featured))>
          <label class="form-check-label" for="is_featured">Tampilkan di Menu Favorit beranda</label>
        </div>
      </div>
    </div>
    <div class="d-flex flex-wrap gap-3 mt-4">
      <button class="btn btn-brown" type="submit">{{ $menu->exists ? 'Simpan Perubahan' : 'Tambah Menu' }}</button>
      <a class="btn btn-cream" href="{{ route('admin.menus.index') }}">Kembali</a>
    </div>
  </form>
</section>
@endsection
