<x-app-layout>

<x-slot name="header">
    <h2 class="fw-semibold text-xl">Edit Tugas</h2>
</x-slot>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-4">

    {{-- CARD FORM --}}
    <div class="card shadow-sm">
        <div class="card-body">

            <h4 class="mb-4">Edit Tugas</h4>

            <form action="{{ route('guru.tugas.update', $tugas->id) }}" method="POST">
                @csrf
                @method('PUT')

                <input type="hidden" name="pengampu_id" value="{{ $tugas->pengampu_id }}">

                <div class="row g-3">

                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Judul Tugas</label>
                        <input type="text"
                               name="judul"
                               class="form-control"
                               value="{{ $tugas->judul }}"
                               required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Deadline</label>
                        <input type="date"
                               name="deadline"
                               class="form-control"
                               value="{{ $tugas->deadline }}"
                               required>
                    </div>

                </div>

                {{-- BUTTON --}}
                <div class="mt-4 d-flex gap-2">

                    <button class="btn btn-primary px-4">
                        Update
                    </button>

                    <a href="{{ route('guru.mapel.show', $tugas->pengampu_id) }}"
                       class="btn btn-secondary px-4">
                        Kembali
                    </a>

                </div>

            </form>

        </div>
    </div>

</div>

</x-app-layout>