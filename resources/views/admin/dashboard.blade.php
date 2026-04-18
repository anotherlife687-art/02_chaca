<x-app-layout>

    <x-slot name="header">
        <h2 class="fw-bold text-dark">
            {{ __('Dashboard Admin') }}
        </h2>
    </x-slot>

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <div class="container py-4">

        {{-- WELCOME --}}
        <div class="card shadow-sm border-0 rounded-4 mb-4">
            <div class="card-body text-center">
                <h3 class="fw-bold text-primary mb-2">
                    👋 Selamat Datang, Admin!
                </h3>
                <p class="text-muted mb-0">
                    Kelola seluruh data sistem dengan mudah melalui dashboard ini.
                </p>
            </div>
        </div>

        {{-- MENU --}}
        <div class="row g-4">

            {{-- DATA USER --}}
            <div class="col-md-4">
                <div class="card text-center shadow-sm border-0 rounded-4 h-100">
                    <div class="card-body">
                        <h5 class="fw-bold">👤 Data User</h5>
                        <p class="text-muted small">Kelola akun pengguna</p>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-primary btn-sm">
                            Lihat Data
                        </a>
                    </div>
                </div>
            </div>

            {{-- DATA MAPEL --}}
            <div class="col-md-4">
                <div class="card text-center shadow-sm border-0 rounded-4 h-100">
                    <div class="card-body">
                        <h5 class="fw-bold">📚 Data Mapel</h5>
                        <p class="text-muted small">Kelola mata pelajaran</p>
                        <a href="{{ route('admin.mapel.index') }}" class="btn btn-success btn-sm">
                            Lihat Data
                        </a>
                    </div>
                </div>
            </div>

            {{-- DATA PENGAMPU --}}
            <div class="col-md-4">
                <div class="card text-center shadow-sm border-0 rounded-4 h-100">
                    <div class="card-body">
                        <h5 class="fw-bold">👩‍🏫 Data Pengampu</h5>
                        <p class="text-muted small">Kelola pengampu mapel</p>
                        <a href="{{ route('admin.pengampu.index') }}" class="btn btn-warning btn-sm">
                            Lihat Data
                        </a>
                    </div>
                </div>
            </div>

        </div>

    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</x-app-layout>