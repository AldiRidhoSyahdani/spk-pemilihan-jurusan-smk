@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-white py-3 border-bottom">
        <h4 class="mb-0 fw-bold text-dark"><i class="bi bi-person-gear text-success me-2"></i>Kelola Profil</h4>
        <p class="text-muted small mb-0 mt-1">Perbarui informasi profil dan kata sandi Anda di bawah ini.</p>
    </div>

    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form action="{{ route('guru.profil.update') }}" method="POST" novalidate>
            @csrf

            <div class="row">
                <div class="col-md-6">
                    <h6 class="text-muted text-uppercase small fw-bold mb-3 border-bottom pb-2">Informasi Pribadi</h6>
                    
                    <div class="mb-3">
                        <label for="nip" class="form-label fw-semibold">NIP (Nomor Induk Pegawai)</label>
                        <input type="text" id="nip" class="form-control" value="{{ $guru->nip }}" readonly disabled>
                        <div class="form-text text-muted">NIP tidak dapat diubah secara mandiri. Hubungi administrator jika terdapat kekeliruan.</div>
                    </div>

                    <div class="mb-3">
                        <label for="nama" class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" name="nama" id="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $guru->nama) }}" required>
                        @error('nama')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="jk" class="form-label fw-semibold">Jenis Kelamin</label>
                        <select name="jk" id="jk" class="form-select @error('jk') is-invalid @enderror" required>
                            <option value="L" {{ old('jk', $guru->jk) === 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jk', $guru->jk) === 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('jk')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $guru->email) }}" required>
                        @error('email')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="role" class="form-label fw-semibold">Jabatan / Role</label>
                        <input type="text" id="role" class="form-control" value="{{ $guru->role }}" readonly disabled>
                    </div>
                </div>

                <div class="col-md-6">
                    <h6 class="text-muted text-uppercase small fw-bold mb-3 border-bottom pb-2">Informasi Akun Login</h6>

                    <div class="mb-3">
                        <label for="username" class="form-label fw-semibold">Username</label>
                        <input type="text" name="username" id="username" class="form-control @error('username') is-invalid @enderror" value="{{ old('username', $guru->username) }}" required>
                        @error('username')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                        <div class="form-text">Username digunakan untuk masuk ke dalam sistem.</div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Password Baru</label>
                        <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="Kosongkan jika tidak ingin diubah">
                        @error('password')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                        <div class="form-text">Minimal 6 karakter.</div>
                    </div>

                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control @error('password_confirmation') is-invalid @enderror" placeholder="Ulangi password baru">
                        @error('password_confirmation')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="mt-4 border-top pt-3">
                <button type="submit" class="btn btn-success rounded-3 px-4 py-2 fw-semibold">
                    <i class="bi bi-save me-1"></i> Perbarui Profil
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
