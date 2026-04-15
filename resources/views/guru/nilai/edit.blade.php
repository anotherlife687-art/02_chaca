<x-app-layout>
<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Edit Nilai
    </h2>
</x-slot>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5 mb-5">
    <div class="card shadow-sm">
        <div class="card-body">

            <h5 class="mb-4">Edit Nilai Siswa</h5>

            <form action="{{ route('guru.nilai.update', $nilai->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="fw-bold">Nama Siswa</label>
                    <input type="text" class="form-control"
                           value="{{ $nilai->siswa->name ?? '-' }}" disabled>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Mata Pelajaran</label>
                    <input type="text" class="form-control"
                           value="{{ $nilai->mapel->name ?? '-' }}" disabled>
                </div>

                <div class="mb-3">
                    <label class="fw-bold">Nilai</label>
                    <input type="number"
                           name="nilai"
                           class="form-control @error('nilai') is-invalid @enderror"
                           min="0" max="100"
                           value="{{ old('nilai', $nilai->nilai) }}"
                           required>

                    @error('nilai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        Update
                    </button>

                    <a href="{{ route('guru.nilai.tugas', $nilai->tugas_id) }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>
                </div>
            </form>

        </div>
    </div>
</div>
</x-app-layout>