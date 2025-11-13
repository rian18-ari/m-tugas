@extends('layouets.app')
@section('title', 'Edit Data Karyawan')
@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <a href="{{ route('datakar') }}" class="btn btn-secondary btn-sm">
                <i class="fa fa-arrow-left"></i> Kembali
            </a>
        </div>
        <div class="card-body">
            <form action="{{ route('update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="name" class="form-label">Nama</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                        value="{{ old('name', $user->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
                        value="{{ old('email', $user->email) }}" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="d-flex">
                    <div class="mb-3 me-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="text" class="form-control @error('password') is-invalid @enderror" id="password"
                            name="password" value="{{ old('password') }}" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3 ml-4">
                        <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                        <input type="text"
                            class="form-control @error('password_confirmation') is-invalid @enderror"
                            id="password_confirmation" name="password_confirmation"
                            value="{{ old('password_confirmation') }}" required>
                        @error('password_confirmation')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="mb-3">  
                    <label for="jabatan" class="form-label">Jabatan</label>
                    <select class="form-select @error('jabatan') is-invalid @enderror" id="jabatan" name="jabatan"
                        required>
                        <option value="" disabled>Pilih Jabatan</option>
                        <option value="Admin" {{ old('jabatan', $user->jabatan) == 'Admin' ? 'selected' : '' }}>Admin
                        </option>
                        <option value="Karyawan"
                            {{ old('jabatan', $user->jabatan) == 'Karyawan' ? 'selected' : '' }}>Karyawan</option>
                    </select>
                    @error('jabatan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror   
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>   
            </form>
        </div>
    </div>
    @error('email')
        <script>
            Swal.fire({
                title: "Oh,Tidak !",
                text: "Tolong Masukan Email dan Password!",
                icon: "warning"
            });
        </script>
    @enderror
    @error('password')
        <script>
            Swal.fire({
                title: "Oh,Tidak !",
                text: "Periksa Lagi Ya!",
                icon: "warning"
            });
        </script>
    @enderror
    @error('password_confirmation')
        <script>
            Swal.fire({
                title: "Oh,Tidak !",
                text: "Periksa Lagi Ya!",
                icon: "warning"
            });
        </script>
    @enderror