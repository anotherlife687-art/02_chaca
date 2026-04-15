<x-app-layout>
<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Input Nilai') }}
    </h2>
</x-slot>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5 mb-5">
    <h4>Input Nilai - {{ $tugas->judul }}</h4>

    {{-- FORM SIMPAN NILAI --}}
    <form action="{{ route('guru.nilai.store') }}" method="POST">
        @csrf
        <input type="hidden" name="tugas_id" value="{{ $tugas->id }}">

        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Nama</th>
                    <th width="120">Nilai</th>
                    <th width="220">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($siswas as $s)
                <tr>
                    <td>{{ $s->name }}</td>
                    <td>
                        <input type="number"
                               name="nilai[{{ $s->id }}]"
                               class="form-control"
                               min="0"
                               max="100"
                               value="{{ $nilaiList[$s->id] ?? '' }}">
                    </td>
                    <td>
                        @if(isset($nilais_id[$s->id]))
                            <a href="{{ route('guru.nilai.show', $nilais_id[$s->id]) }}"
                               class="btn btn-info btn-sm">
                                Detail
                            </a>

                            <a href="{{ route('guru.nilai.edit', $nilais_id[$s->id]) }}"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <button type="button"
                                    class="btn btn-danger btn-sm"
                                    onclick="hapusNilai({{ $nilais_id[$s->id] }})">
                                Hapus
                            </button>
                        @else
                            <span class="text-muted">Belum dinilai</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <button type="submit" class="btn btn-primary">
            Simpan Nilai
        </button>

       <a href="{{ route('guru.mapel.show', $tugas->pengampu_id) }}" class="btn btn-secondary">
    Kembali
</a>
    </form>

    {{-- FORM DELETE TERSEMBUNYI --}}
    <form id="form-hapus" method="POST" style="display:none;">
        @csrf
        @method('DELETE')
    </form>
</div>

<script>
    function hapusNilai(id) {
        if (!confirm('Yakin hapus nilai ini?')) return;

        const form = document.getElementById('form-hapus');
        form.action = `/guru/nilai/${id}`;
        form.submit();
    }
</script>

</x-app-layout>