<x-app-layout>

<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Tambah Mapel
    </h2>
</x-slot>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5 mb-5" style="background: #f1f1f1; padding: 30px; border-radius: 10px;">
<div class="card border-0 shadow-sm">
<div class="card-body">

{{-- NOTIFIKASI ERROR --}}
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- NOTIFIKASI VALIDASI --}}
@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


<form action="{{ route('admin.mapel.store') }}" method="POST">
@csrf

{{-- NAMA --}}
<div class="mb-3">
    <label class="fw-bold">NAMA MAPEL</label>
    <input type="text" name="name"
           class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name') }}">
</div>

{{-- DURASI --}}
<div class="mb-3">
    <label class="fw-bold">DURASI (JAM)</label>
    <input type="number" name="durasi"
           class="form-control @error('durasi') is-invalid @enderror"
           value="{{ old('durasi') }}">
</div>


<button class="btn btn-primary">SIMPAN</button>
<a href="{{ route('admin.mapel.index') }}" class="btn btn-secondary">
    KEMBALI
</a>

</form>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</x-app-layout>