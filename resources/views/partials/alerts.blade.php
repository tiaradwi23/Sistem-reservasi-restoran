@if (session('success'))
  <div class="alert alert-success border-0 shadow-sm" role="alert">{{ session('success') }}</div>
@endif
@if ($errors->any())
  <div class="alert alert-danger border-0 shadow-sm" role="alert">
    <strong>Periksa kembali isian Anda:</strong>
    <ul class="mb-0 mt-1">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
  </div>
@endif
