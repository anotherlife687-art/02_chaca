<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit User') }}
        </h2>
    </x-slot>

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <div class="container mt-5 mb-5" style="background:#f2f2f2; padding:30px; border-radius:10px">

        <div class="row">
            <div class="col-md-12">

                <div class="card border-0 shadow-sm rounded">
                    <div class="card-body">

                        <form action="{{ route('admin.users.update', $user->id) }}"
                              method="POST"
                              enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            {{-- PHOTO --}}
                            <div class="mb-3">
                                <label class="fw-bold">PHOTO</label>
                                <input type="file" name="photo"
                                       class="form-control @error('photo') is-invalid @enderror">

                                @if($user->photo)
                                    <img src="{{ asset('storage/users/'.$user->photo) }}"
                                         width="90" class="mt-2 rounded">
                                @endif

                                @error('photo')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- NAME --}}
                            <div class="mb-3">
                                <label class="fw-bold">NAME</label>
                                <input type="text"
                                       name="name"
                                       value="{{ old('name',$user->name) }}"
                                       class="form-control @error('name') is-invalid @enderror">
                                @error('name')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- EMAIL --}}
                            <div class="mb-3">
                                <label class="fw-bold">EMAIL</label>
                                <input type="email"
                                       name="email"
                                       value="{{ old('email',$user->email) }}"
                                       class="form-control @error('email') is-invalid @enderror">
                                @error('email')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- PASSWORD --}}
                            <div class="mb-3">
                                <label class="fw-bold">
                                    PASSWORD <small class="text-muted">(kosongkan jika tidak diubah)</small>
                                </label>
                                <input type="password"
                                       name="password"
                                       class="form-control @error('password') is-invalid @enderror">
                                @error('password')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- ROLE --}}
                            <div class="mb-3">
                                <label class="fw-bold">ROLE</label>
                                <select name="role" class="form-control @error('role') is-invalid @enderror">
                                    <option value="">-- Pilih Role --</option>
                                    <option value="admin" {{ $user->role=='admin'?'selected':'' }}>Admin</option>
                                    <option value="guru" {{ $user->role=='guru'?'selected':'' }}>Guru</option>
                                    <option value="siswa" {{ $user->role=='siswa'?'selected':'' }}>Siswa</option>
                                </select>
                                @error('role')
                                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- GENDER --}}
                            <div class="mb-3">
                                <label class="fw-bold">GENDER</label>
                                <select name="gender" class="form-control">
                                    <option value="">-- Pilih Gender --</option>
                                    <option value="male" {{ $user->gender=='male'?'selected':'' }}>Laki-laki</option>
                                    <option value="female" {{ $user->gender=='female'?'selected':'' }}>Perempuan</option>
                                </select>
                            </div>

                            {{-- ADDRESS --}}
                            <div class="mb-3">
                                <label class="fw-bold">ADDRESS</label>
                                <textarea name="address"
                                          class="form-control"
                                          rows="2">{{ old('address',$user->address) }}</textarea>
                            </div>

                            <div class="row">
                                {{-- BIRTH PLACE --}}
                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold">BIRTH PLACE</label>
                                    <input type="text"
                                           name="birth_place"
                                           value="{{ old('birth_place',$user->birth_place) }}"
                                           class="form-control">
                                </div>

                                {{-- BIRTH DATE --}}
                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold">BIRTH DATE</label>
                                    <input type="date"
                                           name="birth_date"
                                           value="{{ old('birth_date',$user->birth_date) }}"
                                           class="form-control">
                                </div>
                            </div>

                            {{-- NO HP --}}
                            {{-- NO HP --}}
<div class="mb-4">
    <label class="fw-bold">NO HP</label>

    <input type="text"
       name="no_hp"
       value="{{ old('no_hp') }}"
       class="form-control @error('no_hp') is-invalid @enderror"
       maxlength="13"
       minlength="12"
       pattern="[0-9]{12,13}"
       oninput="this.value=this.value.replace(/[^0-9]/g,'')">
       
    {{-- ERROR MESSAGE --}}
    @error('no_hp')
        <div class="alert alert-danger mt-2">
            {{ $message }}
        </div>
    @enderror

    {{-- INFO HELPER --}}
    @if(!$errors->has('no_hp'))
        <small class="text-muted">
            Nomor HP harus 12–13 digit angka (tanpa huruf atau simbol).
        </small>
    @endif
</div>

                            {{-- BUTTON --}}
                            <button type="submit" class="btn btn-primary me-2">
                                UPDATE
                            </button>
                            <a href="{{ route('admin.dashboard') }}"
                               class="btn btn-secondary">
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