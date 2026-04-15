<x-app-layout>
<x-slot name="header">
    <h2 class="font-semibold text-xl">Tambah Pengampu</h2>
</x-slot>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5 mb-5" style="background: #f1f1f1; padding: 30px; border-radius: 10px;">
<div class="card border-0 shadow-sm">
<div class="card-body">

<form action="{{ route('admin.pengampu.store') }}" method="POST">
@csrf

{{-- ================= GURU ================= --}}
<div class="mb-3">
    <label class="fw-bold">PENGAMPU</label>
    <select name="guru_id"
            id="guru"
            class="form-control"
            required
            {{ request('guru_id') ? 'disabled' : '' }}>

        <option value="">-- Pilih Guru --</option>

        @foreach($gurus as $guru)
            <option value="{{ $guru->id }}"
                {{ (string)$guru->id === request('guru_id') ? 'selected' : '' }}>
                {{ $guru->name }}
            </option>
        @endforeach
    </select>

    {{-- hidden input karena select disabled --}}
    @if(request('guru_id'))
        <input type="hidden" name="guru_id" value="{{ request('guru_id') }}">
    @endif
</div>

{{-- ================= MAPEL ================= --}}
<div class="mb-3">
    <label class="fw-bold">MAPEL</label>
    <select name="mapel_id" id="mapel" class="form-control" required>
        <option value="">-- Pilih Mapel --</option>
    </select>
</div>

<button class="btn btn-primary">SAVE</button>
<a href="{{ route('admin.pengampu.index') }}" class="btn btn-warning">
    KEMBALI
</a>

</form>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.getElementById('guru').addEventListener('change', function () {
    let guruId = this.value;
    let mapelSelect = document.getElementById('mapel');

    mapelSelect.innerHTML = '<option value="">Loading...</option>';

    if (!guruId) {
        mapelSelect.innerHTML = '<option value="">-- Pilih Mapel --</option>';
        return;
    }

    fetch(`/admin/pengampu/mapel-by-guru/${guruId}`)
        .then(res => res.json())
        .then(data => {
            mapelSelect.innerHTML = '<option value="">-- Pilih Mapel --</option>';

            if (data.length === 0) {
                mapelSelect.innerHTML =
                    '<option value="">Semua mapel sudah diampu</option>';
            }

            data.forEach(mapel => {
                mapelSelect.innerHTML +=
                    `<option value="${mapel.id}">${mapel.name}</option>`;
            });
        });
});

/* AUTO LOAD MAPEL SAAT HALAMAN DIBUKA */
document.addEventListener('DOMContentLoaded', function () {
    let guruSelect = document.getElementById('guru');
    if (guruSelect.value) {
        guruSelect.dispatchEvent(new Event('change'));
    }
});
</script>

</x-app-layout>