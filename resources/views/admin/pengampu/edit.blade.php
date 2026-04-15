<x-app-layout>
<x-slot name="header">
    <h2 class="font-semibold text-xl">Edit Pengampu</h2>
</x-slot>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5 mb-5" style="background:#f1f1f1;padding:30px;border-radius:10px;">
<div class="card border-0 shadow-sm">
<div class="card-body">

{{-- FORM UPDATE GURU --}}
<form action="{{ route('admin.pengampu.update',$pengampu->id) }}" method="POST">
@csrf
@method('PUT')

<div class="mb-3">
    <label class="fw-bold">PENGAMPU</label>

    {{-- tampilkan nama guru tapi tidak bisa diedit --}}
    <select class="form-select" disabled>
        <option selected>
            {{ $pengampu->guru->name }}
        </option>
    </select>

    {{-- supaya tetap terkirim ke controller --}}
    <input type="hidden" name="guru_id" value="{{ $pengampu->guru_id }}">
</div>

<a href="{{ route('admin.pengampu.index') }}" class="btn btn-secondary">
    KEMBALI
</a>
</form>

<hr>


{{-- MAPEL YANG SUDAH DIAMPU --}}
<div class="mb-3">
    <label class="fw-bold">MAPEL YANG DIAMPU</label>

    <ul class="list-group">
        @foreach ($pengampusGuru as $p)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                {{ $p->mapel->name }}

                <form action="{{ route('admin.pengampu.destroy', $p->id) }}"
                      method="POST"
                      onsubmit="return confirm('Hapus mapel ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </li>
        @endforeach
    </ul>
</div>

{{-- TOMBOL TAMBAH MAPEL --}}
@if($mapelsTersedia->count())
<button class="btn btn-success mb-3"
        onclick="document.getElementById('formTambahMapel').classList.toggle('d-none')">
    + Tambah Mapel
</button>
@endif

{{-- FORM TAMBAH MAPEL (AWALNYA HIDDEN) --}}
@if($mapelsTersedia->count())
<form id="formTambahMapel"
      action="{{ route('admin.pengampu.store') }}"
      method="POST"
      class="d-none">
@csrf

<input type="hidden" name="guru_id" value="{{ $pengampu->guru_id }}">

<div class="mb-3">
    <label class="fw-bold">PILIH MAPEL</label>
    <select name="mapel_id" class="form-select" required>
        <option value="">-- Pilih Mapel --</option>
        @foreach ($mapelsTersedia as $mapel)
            <option value="{{ $mapel->id }}">{{ $mapel->name }}</option>
        @endforeach
    </select>
</div>

<button class="btn btn-primary">SIMPAN MAPEL</button>
</form>
@endif

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</x-app-layout>