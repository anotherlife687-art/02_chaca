<x-app-layout>

<x-slot name="header">
    <h2 class="fw-semibold text-xl">Daftar Tugas</h2>
</x-slot>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-4">

    {{-- HEADER --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h4 class="mb-1">{{ $pengampu->mapel->nama_mapel }}</h4>
            <small class="text-muted">Kelola tugas & penilaian</small>
        </div>
    </div>

    {{-- FORM --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('guru.tugas.store') }}" method="POST" class="row g-3">
                @csrf
                <input type="hidden" name="pengampu_id" value="{{ $pengampu->id }}">

                <div class="col-md-5">
                    <input type="text" name="judul" class="form-control"
                           placeholder="Judul Tugas" required>
                </div>

                <div class="col-md-4">
                    <input type="date" name="deadline" class="form-control" required>
                </div>

                <div class="col-md-3">
                    <button class="btn btn-primary w-100">
                        + Tambah Tugas
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- TABEL --}}
    <div class="card shadow-sm">
        <div class="card-body p-0">

            <table class="table table-bordered table-striped table-hover align-middle mb-0">
                <thead class="table-dark text-center">
                    <tr>
                        <th style="width:60px">No</th>
                        <th class="text-start">Judul</th>
                        <th style="width:180px">Deadline</th>
                        <th style="width:260px">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($tugas as $t)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>

                        <td class="fw-semibold">
                            {{ $t->judul }}
                        </td>

                        <td class="text-center">
    @php
        $deadline = \Carbon\Carbon::parse($t->deadline);
    @endphp

    {{ $deadline->format('d M Y') }}

    <div class="mt-1">
        @if($deadline->isPast())
            <span class="badge bg-danger">Terlambat</span>
        @elseif($deadline->isToday())
            <span class="badge bg-warning text-dark">Hari ini</span>
        @else
            <span class="badge bg-success">Aktif</span>
        @endif
    </div>
</td>

                        <td class="text-center">

                            <div class="d-flex justify-content-center gap-2">

                                <a href="{{ route('guru.nilai.tugas', $t->id) }}"
                                   class="btn btn-success btn-sm">
                                    Nilai
                                </a>

                                <a href="{{ route('guru.tugas.edit', $t->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('guru.tugas.delete', $t->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin hapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>

                            </div>

                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-3">
                            Belum ada tugas
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>

</div>

</x-app-layout>