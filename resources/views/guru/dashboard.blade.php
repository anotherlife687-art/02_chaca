<x-app-layout>

    <x-slot name="header">
        <h2 class="fw-bold text-dark">
            {{ __('Dashboard Guru') }}
        </h2>
    </x-slot>

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <div class="container py-4">

        {{-- WELCOME HEADER --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body text-center">
                <h4 class="fw-bold text-primary mb-1">👋 Selamat Datang, Guru!</h4>
                <p class="text-muted mb-0">
                    Silakan pilih mata pelajaran yang Anda ampu
                </p>
            </div>
        </div>

        @if($pengampus->isEmpty())
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body text-center py-5">
                    <h5 class="text-muted mb-2">Belum Ada Pengampu</h5>
                    <p class="text-muted mb-0">
                        Anda belum ditugaskan sebagai pengampu mapel.
                    </p>
                </div>
            </div>
        @else

            <div class="row g-4">
                @foreach($pengampus as $pengampu)
                    <div class="col-md-4">
                        <div class="card shadow-sm border-0 rounded-4 h-100 text-center">

                            <div class="card-body d-flex flex-column justify-content-between">

                                <div>
                                    <h5 class="fw-bold mb-2 text-dark">
                                        📚 {{ $pengampu->mapel->name }}
                                    </h5>
                                    <p class="text-muted small">
                                        Mata pelajaran yang Anda ampu
                                    </p>
                                </div>

                                <div class="mt-3">
                                    <a href="{{ route('guru.mapel.show', $pengampu->id) }}"
                                       class="btn btn-primary btn-sm px-4">
                                       Masuk Mapel
                                    </a>
                                </div>

                            </div>

                        </div>
                    </div>
                @endforeach
            </div>

        @endif

    </div>

</x-app-layout>