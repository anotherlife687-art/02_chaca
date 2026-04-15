<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah User Baru') }}
        </h2>
    </x-slot>

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <div class="container mt-5 mb-5" style="background: lightgray; padding: 30px; border-radius: 8px;">

        <div class="row">
            <div class="col-md-12">

                <div class="card border-0 shadow-sm rounded">
                    <div class="card-body">

                        <form action="{{ route('admin.users.store') }}"
                              method="POST"
                              enctype="multipart/form-data">
                            @csrf

                            {{-- PHOTO --}}
                            <div class="form-group mb-3">
                                <label class="fw-bold">PHOTO</label>
                                <input type="file"
                                       class="form-control @error('photo') is-invalid @enderror"
                                       name="photo">
                                @error('photo')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- NAME --}}
                            <div class="form-group mb-3">
                                <label class="fw-bold">NAME</label>
                                <input type="text"
                                       class="form-control @error('name') is-invalid @enderror"
                                       name="name"
                                       value="{{ old('name') }}"
                                       placeholder="Masukkan Nama User">
                                @error('name')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- EMAIL --}}
                            <div class="form-group mb-3">
                                <label class="fw-bold">EMAIL</label>
                                <input type="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       name="email"
                                       value="{{ old('email') }}"
                                       placeholder="Masukkan Email User">
                                @error('email')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- PASSWORD --}}
                            <div class="form-group mb-3">
                                <label class="fw-bold">PASSWORD</label>
                                <input type="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       name="password"
                                       placeholder="Masukkan Password">
                                @error('password')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- ROLE --}}
                            <div class="form-group mb-3">
                                <label class="fw-bold">ROLE</label>
                                <select name="role"
                                        class="form-control @error('role') is-invalid @enderror">
                                    <option value="">-- Pilih Role --</option>
                                    <option value="admin" {{ old('role')=='admin'?'selected':'' }}>Admin</option>
                                    <option value="guru" {{ old('role')=='guru'?'selected':'' }}>Guru</option>
                                    <option value="siswa" {{ old('role')=='siswa'?'selected':'' }}>Siswa</option>
                                </select>
                                @error('role')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- GENDER --}}
                            <div class="form-group mb-3">
                                <label class="fw-bold">GENDER</label>
                                <select name="gender"
                                        class="form-control @error('gender') is-invalid @enderror">
                                    <option value="">-- Pilih Gender --</option>
                                    <option value="male" {{ old('gender')=='male'?'selected':'' }}>Laki-laki</option>
                                    <option value="female" {{ old('gender')=='female'?'selected':'' }}>Perempuan</option>
                                </select>
                                @error('gender')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- ADDRESS --}}
                            <div class="form-group mb-3">
                                <label class="fw-bold">ADDRESS</label>
                                <textarea name="address"
                                        rows="3"
                                        class="form-control @error('address') is-invalid @enderror"
                                        placeholder="Alamat lengkap">{{ old('address') }}</textarea>
                                @error('address')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                {{-- BIRTH PLACE --}}
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="fw-bold">BIRTH PLACE</label>
                                        <input type="text"
                                               class="form-control @error('birth_place') is-invalid @enderror"
                                               name="birth_place"
                                               value="{{ old('birth_place') }}"
                                               placeholder="Tempat Lahir">
                                        @error('birth_place')
                                            <div class="alert alert-danger mt-2">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>

                                {{-- BIRTH DATE --}}
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="fw-bold">BIRTH DATE</label>
                                        <input type="date"
                                               class="form-control @error('birth_date') is-invalid @enderror"
                                               name="birth_date"
                                               value="{{ old('birth_date') }}">
                                        @error('birth_date')
                                            <div class="alert alert-danger mt-2">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            {{-- NO HP --}}
                            <div class="form-group mb-3">
                                <label class="fw-bold">NO HP</label>
                                <input type="text"
                                       class="form-control @error('no_hp') is-invalid @enderror"
                                       name="no_hp"
                                       value="{{ old('no_hp') }}"
                                       placeholder="Nomor HP">
                                @error('no_hp')
                                    <div class="alert alert-danger mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            {{-- BUTTON --}}
                            <button type="submit" class="btn btn-md btn-primary me-3">
                                SAVE
                            </button>
                            <button type="reset" class="btn btn-md btn-warning">
                                RESET
                            </button>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</x-app-layout>