<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Nilai Siswa') }}
        </h2>
    </x-slot>

     {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <div class="container mt-5 mb-5" style="background:#f2f2f2; padding:30px; border-radius:10px">


        <div class="row">
            <div class="col-md-12">

                <div class="card border-0 shadow-sm rounded">
                    <div class="card-body">

                        <form action="{{ route('guru.nilai.store') }}" method="POST">
                            @csrf

                            {{-- SISWA --}}
                            <div class="form-group mb-3">
                                <label class="fw-bold">SISWA</label>
                                <select name="siswa_id"
                                        class="form-control @error('siswa_id') is-invalid @enderror">
                                    <option value="">-- Pilih Siswa --</option>
                                    @foreach ($siswas as $siswa)
                                        <option value="{{ $siswa->id }}"
                                            {{ old('siswa_id') == $siswa->id ? 'selected' : '' }}>
                                            {{ $siswa->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('siswa_id')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- MAPEL --}}
                            <div class="form-group mb-3">
                                <label class="fw-bold">MAPEL</label>
                                <input type="text"
                                       class="form-control"
                                       value="{{ $mapel->name }}"
                                       readonly>
                                <input type="hidden" name="mapel_id" value="{{ $mapel->id }}">
                            </div>

                            {{-- NILAI --}}
                            <div class="form-group mb-3">
                                <label class="fw-bold">NILAI</label>
                                <input type="number"
                                       name="nilai"
                                       class="form-control @error('nilai') is-invalid @enderror"
                                       value="{{ old('nilai') }}"
                                       min="0"
                                       max="100"
                                       placeholder="Masukkan Nilai (0 - 100)">
                                @error('nilai')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- BUTTON --}}
                            <button type="submit" class="btn btn-md btn-primary me-3">
                                SAVE
                            </button>

                            <a href="{{ route('guru.dashboard') }}" class="btn btn-md btn-secondary">
                                KEMBALI
                            </a>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</x-app-layout>