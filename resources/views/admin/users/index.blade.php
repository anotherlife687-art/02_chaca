<x-app-layout>

    <x-slot name="header">
    <h2 class="font-semibold text-xl">Data User</h2>
</x-slot>

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <div class="container mt-5 mb-5">

        <div class="card border-0 shadow-sm rounded">
            <div class="card-body">

                {{-- HEADER --}}
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="mb-0">Data Semua User</h4>

                    <a href="{{ route('admin.users.create') }}" class="btn btn-success">
                        + Tambah User
                    </a>
                </div>

                {{-- SEARCH --}}
                <form method="GET" class="mb-3">
                    <div class="input-group">
                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               class="form-control"
                               placeholder="Cari nama atau email user...">
                    </div>
                </form>

                {{-- TABLE --}}
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light text-center">
                        <tr>
                            <th>NO</th>
                            <th>PHOTO</th>
                            <th>NAME</th>
                            <th>EMAIL</th>
                            <th>ROLE</th>
                            <th>GENDER</th>
                            <th>NO HP</th>
                            <th>ACTION</th>
                        </tr>
                    </thead>
                   <tbody>
@php
    $groupedUsers = $users->groupBy('role');
    $no = $users->firstItem();
@endphp

@foreach (['admin','guru','siswa'] as $role)
    @if(isset($groupedUsers[$role]))

        {{-- ROLE HEADER --}}
        
        @foreach ($groupedUsers[$role] as $user)
        <tr>
            {{-- NO --}}
            <td class="text-center">{{ $no++ }}</td>

            {{-- PHOTO --}}
            <td class="text-center">
                @if($user->photo)
                    <img src="{{ asset('storage/users/'.$user->photo) }}"
                         class="rounded-circle object-fit-cover"
                         style="width:70px; height:70px;">
                @else
                    -
                @endif
            </td>

            {{-- NAME --}}
            <td>{{ $user->name }}</td>

            {{-- EMAIL --}}
            <td>{{ $user->email }}</td>

            {{-- ROLE --}}
            <td class="text-center">
                <span class="badge 
                    @if($user->role=='admin') bg-danger
                    @elseif($user->role=='guru') bg-primary
                    @else bg-success @endif">
                    {{ ucfirst($user->role) }}
                </span>
            </td>

            {{-- GENDER --}}
            <td class="text-center">{{ $user->gender ?? '-' }}</td>

            {{-- NO HP --}}
            <td>{{ $user->no_hp ?? '-' }}</td>

            {{-- ACTION --}}
            <td class="text-center">
                <button class="btn btn-info btn-sm"
                        data-bs-toggle="modal"
                        data-bs-target="#detailUser{{ $user->id }}">
                    Detail
                </button>

                <a href="{{ route('admin.users.edit', $user->id) }}"
                   class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="{{ route('admin.users.destroy', $user->id) }}"
                      method="POST"
                      class="d-inline"
                      onsubmit="return confirm('Yakin hapus user ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
        
        @endforeach

    @endif
@endforeach
</tbody>

                    </table>

                {{-- PAGINATION --}}
                <div class="mt-3">
                    {{ $users->withQueryString()->links('pagination::bootstrap-5') }}
                </div>

            </div>
        </div>

    </div>

    {{-- MODAL DETAIL (DILUAR TABLE) --}}
    @foreach ($users as $user)
        <div class="modal fade" id="detailUser{{ $user->id }}" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">Detail User</h5>
                        <button class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-4 text-center">
                                @if($user->photo)
                                    <img src="{{ asset('storage/users/'.$user->photo) }}"
                                         class="img-fluid rounded mb-3">
                                @else
                                    <span class="text-muted">No Photo</span>
                                @endif
                            </div>
                            <div class="col-md-8">
                                <table class="table table-borderless">
                                    <tr>
                                        <th>Nama</th>
                                        <td>{{ $user->name }}</td>
                                    </tr>
                                    <tr>
                                        <th>Email</th>
                                        <td>{{ $user->email }}</td>
                                    </tr>
                                    <tr>
                                        <th>Role</th>
                                        <td>{{ ucfirst($user->role) }}</td>
                                    </tr>
                                    <tr>
                                        <th>Gender</th>
                                        <td>{{ $user->gender ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Alamat</th>
                                        <td>{{ $user->address ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Tempat Lahir</th>
                                        <td>{{ $user->birth_place ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Tanggal Lahir</th>
                                        <td>{{ $user->birth_date ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>No HP</th>
                                        <td>{{ $user->no_hp ?? '-' }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">
                            Tutup
                        </button>

                        <button href="{{ route('admin.users.edit', $user->id) }}"
                   class="btn btn-warning btn-sm">
                    Edit
                        </button>
                    </div>

                    

                </div>
            </div>
        </div>
    @endforeach

    <script>
let timer = null;

document.getElementById('searchInput').addEventListener('keyup', function () {
    clearTimeout(timer);

    timer = setTimeout(() => {
        this.form.submit();
    }, 500); // delay 0.5 detik biar gak spam request
});
</script>


    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</x-app-layout>