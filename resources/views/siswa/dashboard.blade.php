<x-app-layout>
    <x-slot name="header">
        <h2 class="fw-bold text-dark">
            {{ __('Dashboard Siswa') }}
        </h2>
    </x-slot>

    {{-- Tambahkan Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <div class="py-4">
        <div class="container">

            <div class="card shadow-sm border-0 rounded-4">

                <div class="card-body">

                    <h4 class="mb-4 fw-bold text-primary">
                        📊 Nilai Saya
                    </h4>

                    <div class="table-responsive">

                        <table class="table table-bordered table-hover align-middle">

                            <thead class="table-dark text-center">
                                <tr>
                                    <th style="width: 200px;">Mapel</th>
                                    <th>Tugas</th>
                                    <th style="width: 200px;">Pengampu</th>
                                    <th style="width: 120px;">Nilai</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($nilai as $n)
                                <tr>

                                    {{-- MAPEL --}}
                                    <td class="fw-semibold">
                                        {{ $n->tugas->pengampu->mapel->name ?? '-' }}
                                    </td>

                                    {{-- TUGAS --}}
                                    <td>
                                        {{ $n->tugas->judul ?? '-' }}
                                    </td>

                                    {{-- PENGAMPU --}}
                                    <td>
                                        {{ $n->tugas->pengampu->guru->name ?? '-' }}
                                    </td>

                                    {{-- NILAI --}}
                                    <td class="text-center">
                                        @php
                                            $nilai = $n->nilai;
                                        @endphp

                                        @if($nilai >= 85)
                                            <span class="badge bg-success px-3 py-2">{{ $nilai }}</span>
                                        @elseif($nilai >= 70)
                                            <span class="badge bg-warning text-dark px-3 py-2">{{ $nilai }}</span>
                                        @else
                                            <span class="badge bg-danger px-3 py-2">{{ $nilai }}</span>
                                        @endif
                                    </td>

                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        Belum ada nilai yang tersedia
                                    </td>
                                </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>
    </div>
</x-app-layout>