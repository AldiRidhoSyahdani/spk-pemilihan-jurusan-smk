@extends('layouts.app')

@section('content')

<div class="card shadow-sm mt-3">

    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0">
            <i class="bi bi-person-plus-fill me-2"></i>
            Tambah Guru
        </h4>
    </div>

    <div class="card-body">

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('guru.store') }}" method="POST" novalidate>

            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Guru</label>
                <input type="text"
                       name="nama"
                       class="form-control @error('nama') is-invalid @enderror"
                       value="{{ old('nama') }}"
                       required>
                @error('nama')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">NIP</label>
                <input type="text"
                       name="nip"
                       id="nip"
                       class="form-control @error('nip') is-invalid @enderror"
                       value="{{ old('nip') }}"
                       required>
                @error('nip')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Jenis Kelamin</label>
                <select name="jk" class="form-select @error('jk') is-invalid @enderror" required>
                    <option value="">-- Pilih Jenis Kelamin --</option>
                    <option value="L" {{ old('jk') == 'L' ? 'selected' : '' }}>
                        Laki-laki
                    </option>
                    <option value="P" {{ old('jk') == 'P' ? 'selected' : '' }}>
                        Perempuan
                    </option>
                </select>
                @error('jk')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email"
                       name="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}"
                       required>
                @error('email')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Role</label>
                <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                    <option value="">-- Pilih Role --</option>
                    <option value="Wali Kelas" {{ old('role') == 'Wali Kelas' ? 'selected' : '' }}>
                        Wali Kelas
                    </option>
                    <option value="Guru BK" {{ old('role') == 'Guru BK' ? 'selected' : '' }}>
                        Guru BK
                    </option>
                </select>
                @error('role')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text"
                       name="username"
                       id="username"
                       class="form-control"
                       value="{{ old('nip') }}"
                       readonly>

                <small class="text-muted">
                    Username otomatis mengikuti NIP.
                </small>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password"
                       name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       required>
                @error('password')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror

                <small class="text-muted">
                    Minimal 6 karakter.
                </small>
            </div>

            <div class="mt-4">

                <button type="submit"
                        class="btn btn-success">

                    <i class="bi bi-save me-1"></i>
                    Simpan

                </button>

                <a href="{{ route('guru.index') }}"
                   class="btn btn-secondary">

                    Kembali

                </a>

            </div>

        </form>

    </div>

</div>

<script>

    const nip = document.getElementById('nip');
    const username = document.getElementById('username');

    nip.addEventListener('keyup', function () {
        username.value = this.value;
    });

    nip.addEventListener('change', function () {
        username.value = this.value;
    });

</script>

@endsection