<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Guru') }}
        </h2>
    </x-slot>

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <div class="container mt-5 mb-5">

        @if($pengampus->isEmpty())
            <div class="card border-0 shadow-sm rounded">
                <div class="card-body text-center py-5">
                    <h4 class="text-muted mb-0">Selamat datang 👋</h4>
                    <p class="text-muted">
                        Anda belum ditugaskan sebagai pengampu mapel.
                    </p>
                </div>
            </div>
        @else

            <div class="row">
                @foreach($pengampus as $pengampu)
                    <div class="col-md-4 mb-4">
                        <div class="card shadow-sm border-0">
                            <div class="card-body text-center">

                                <h5 class="mb-3">
                                    {{ $pengampu->mapel->name }}
                                </h5>

                                <a href="{{ route('guru.mapel.show', $pengampu->id) }}"
                                   class="btn btn-primary btn-sm">
                                   Masuk Mapel
                                </a>

                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

        @endif

    </div>

</x-app-layout>