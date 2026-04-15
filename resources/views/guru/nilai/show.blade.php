<x-app-layout>
<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Detail Nilai') }}
    </h2>
</x-slot>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5">
    <h4>Detail Nilai - {{ $nilai->siswa?->name ?? '-' }}</h4>

    <table class="table table-bordered">
        <tr>
            <th>Siswa</th>
            <td>{{ $nilai->siswa?->name ?? '-' }}</td>
        </tr>
        <tr>
            <th>Nilai</th>
            <td>{{ $nilai->nilai ?? '-' }}</td>
        </tr>
        <tr>
            <th>Guru</th>
            <td>{{ $nilai->guru?->name ?? '-' }}</td>
        </tr>
        <tr>
            <th>Mata Pelajaran</th>
            <td>{{ $nilai->mapel?->name ?? '-' }}</td>
        </tr>
        <tr>
            <th>Tugas</th>
            <td>{{ $nilai->tugas?->judul ?? '-' }}</td>
        </tr>
    </table>

    <a href="{{ url()->previous() }}" class="btn btn-secondary">Kembali</a>
</div>
</x-app-layout>