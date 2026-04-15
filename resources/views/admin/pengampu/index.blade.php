<x-app-layout>
<x-slot name="header">
    <h2 class="font-semibold text-xl">Data Pengampu</h2>
</x-slot>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-4">

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card">
<div class="card-body">

{{-- HEADER --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Semua Pengampu</h4>

    <a href="{{ route('admin.pengampu.create') }}" class="btn btn-primary">
        + Tambah Pengampu
    </a>
</div>

<form method="GET" class="mb-3">
    <div class="input-group">
        <input type="text"
               name="search"
               value="{{ request('search') }}"
               class="form-control"
               placeholder="Cari nama guru atau mapel...">
    </div>
</form>

<table class="table table-bordered align-middle">
<thead class="table-light text-center">
<tr>
    <th style="width:60px">NO</th>
    <th>Nama Pengampu</th>
    <th>Mapel</th>
    <th style="width:220px">AKSI</th>
</tr>
</thead>

<tbody>
@forelse($pengampus as $guru)
<tr>
    <td class="text-center">
        {{ $loop->iteration + ($pengampus->currentPage()-1) * $pengampus->perPage() }}
    </td>

    <td>{{ $guru->name }}</td>

    <td>
        @if($guru->pengampus->count())
            <ul class="mb-0">
                @foreach($guru->pengampus as $p)
                    <li>{{ $p->mapel->name }}</li>
                @endforeach
            </ul>
        @else
            <span class="text-muted">Belum ada mapel</span>
        @endif
    </td>

    <td class="text-center">
    <button class="btn btn-info btn-sm" data-bs-toggle="modal"
            data-bs-target="#detailPengampu{{ $guru->id }}">
        Detail
    </button>

    @if($guru->pengampus->count())
        <a href="{{ route('admin.pengampu.edit', $guru->pengampus->first()->id) }}"
           class="btn btn-warning btn-sm">
            Edit
        </a>

        {{-- HAPUS SEMUA PENGAMPU GURU --}}
        <form action="{{ route('admin.pengampu.destroy.byGuru', $guru->id) }}"
              method="POST"
              class="d-inline"
              onsubmit="return confirm('Yakin hapus semua pengampu guru ini?')">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger btn-sm">
                Hapus
            </button>
        </form>
    @else
        <a href="{{ route('admin.pengampu.create', ['guru_id' => $guru->id]) }}"
           class="btn btn-success btn-sm">
            + Mapel
        </a>
    @endif
</td>

</tr>
@empty
<tr>
    <td colspan="4" class="text-center text-muted">
        Data belum tersedia
    </td>
</tr>
@endforelse
</tbody>
</table>

{{ $pengampus->links('pagination::bootstrap-5') }}

</div>
</div>
</div>

{{-- MODAL DETAIL --}}
@foreach ($pengampus as $guru)
<div class="modal fade" id="detailPengampu{{ $guru->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Detail Pengampu</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="row">

                    <div class="col-md-4 text-center">
                        @if($guru->photo)
                            <img src="{{ asset('storage/users/'.$guru->photo) }}"
                                 class="img-fluid rounded mb-3"
                                 style="max-height:200px;">
                        @else
                            <div class="text-muted fst-italic">No Photo</div>
                        @endif
                    </div>

                    <div class="col-md-8">
                        <table class="table table-borderless">
                            <tr>
                                <th>Nama Guru</th>
                                <td>{{ $guru->name }}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>{{ $guru->email }}</td>
                            </tr>
                            <tr>
                                <th>Mapel Diampu</th>
                                <td>
                                    
                                        @foreach($guru->pengampus as $p)
                                            <li>
                                                {{ $p->mapel->name }}
                                                ({{ $p->mapel->durasi }} jam)
                                            </li>
                                        @endforeach
                                    
                                </td>
                            </tr>
                            <tr>
                                <th>Dibuat</th>
                                <td>{{ $guru->created_at->format('d M Y') }}</td>
                            </tr>
                        </table>
                    </div>

                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>

        </div>
    </div>
</div>
@endforeach

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</x-app-layout>