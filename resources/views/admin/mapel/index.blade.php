<x-app-layout>
<x-slot name="header">
    <h2 class="font-semibold text-xl">Data Mapel</h2>
</x-slot>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-4">

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="card">
<div class="card-body">

<a href="{{ route('admin.mapel.create') }}" class="btn btn-primary mb-3">
    + Tambah Mapel
</a>

<table class="table table-bordered">
<thead class="table-light text-center">
<tr>
    <th style="width: 60px;">NO</th>
    <th>Nama Mapel</th>
    <th>Durasi</th>
    <th style="width: 200px;">AKSI</th>
</tr>
</thead>
<tbody>
@forelse($mapels as $mapel)
<tr>
    <td class="text-center">
        {{ $loop->iteration + ($mapels->currentPage()-1) * $mapels->perPage() }}
    </td>
    <td>{{ $mapel->name }}</td>
    <td>{{ $mapel->durasi }} jam</td>
    <td class="text-center">
       <button class="btn btn-info btn-sm"
            data-bs-toggle="modal"
            data-bs-target="#detailMapel{{ $mapel->id }}">
        Detail
    </button>

    <a href="{{ route('admin.mapel.edit', $mapel->id) }}"
       class="btn btn-warning btn-sm">
        Edit
    </a>
        <form action="{{ route('admin.mapel.destroy',$mapel->id) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger btn-sm"
                onclick="return confirm('Yakin ingin menghapus?')">
                HAPUS
            </button>
        </form>
    </td>
</tr>
@empty
<tr>
    <td colspan="4" class="text-center">Data belum tersedia</td>
</tr>
@endforelse
</tbody>
</table>

{{ $mapels->links('pagination::bootstrap-5') }}

</div>
</div>
</div>
{{-- MODAL DETAIL MAPEL --}}
@foreach ($mapels as $mapel)
<div class="modal fade" id="detailMapel{{ $mapel->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Detail Mapel</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="row">

                    {{-- ICON / INFO --}}
                    <div class="col-md-4 text-center">
                        <div class="border rounded p-4">
                            <h1 class="fw-bold">{{ $mapel->durasi }}</h1>
                            <span class="text-muted">Jam</span>
                        </div>
                    </div>

                    {{-- DETAIL --}}
                    <div class="col-md-8">
                        <table class="table table-borderless">
                            <tr>
                                <th>Nama Mapel</th>
                                <td>{{ $mapel->name }}</td>
                            </tr>
                            <tr>
                                <th>Durasi</th>
                                <td>{{ $mapel->durasi }} jam</td>
                            </tr>
                            <tr>
                                <th>Dibuat</th>
                                <td>{{ $mapel->created_at->format('d M Y') }}</td>
                            </tr>
                            <tr>
                                <th>Pengampu</th>
                                <td>
                                    @forelse ($mapel->pengampus as $pengampu)
                                        <span class="badge bg-success">
                                            {{ $pengampu->guru->name }}
                                        </span>
                                    @empty
                                        <span class="text-muted">Belum ada</span>
                                    @endforelse
                                </td>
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