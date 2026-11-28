@extends('layouts.app')

@section('content')

<div class="card shadow-sm mt-3">

    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0">
            <i class="bi bi-pencil-square me-2"></i>
            Edit Guru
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

        <form action="{{ route('guru.update', $guru->id_guru) }}" method="POST" novalidate>

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Guru</label>
                <input type="text"
                       name="nama"
                       class="form-control @error('nama') is-invalid @enderror"
                       value="{{ old('nama', $guru->nama) }}"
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
                       value="{{ old('nip', $guru->nip) }}"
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
                    <option value="L"
                        {{ old('jk', $guru->jk) == 'L' ? 'selected' : '' }}>
                        Laki-laki
                    </option>

                    <option value="P"
                        {{ old('jk', $guru->jk) == 'P' ? 'selected' : '' }}>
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
                       value="{{ old('email', $guru->email) }}"
                       required>
                @error('email')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror

            </div>

            <div class="mb-3">
                <label class="form-label">Role</label>

                <select name="role"
                        class="form-select @error('role') is-invalid @enderror"
                        required>

                    <option value="Wali Kelas"
                        {{ old('role', $guru->role) == 'Wali Kelas' ? 'selected' : '' }}>
                        Wali Kelas
                    </option>

                    <option value="Guru BK"
                        {{ old('role', $guru->role) == 'Guru BK' ? 'selected' : '' }}>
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

                <label class="form-label">
                    Username
                </label>

                <input type="text"
                       id="username"
                       class="form-control"
                       value="{{ old('nip', $guru->username) }}"
                       readonly>

                <small class="text-muted">
                    Username otomatis mengikuti NIP.
                </small>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Password Baru
                </label>

                <input type="password"
                       name="password"
                       class="form-control @error('password') is-invalid @enderror">
                @error('password')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror

                <small class="text-muted">
                    Kosongkan jika password tidak ingin diubah.
                </small>

            </div>

            <div class="mt-4">

                <button type="submit"
                        class="btn btn-warning">

                    <i class="bi bi-save me-1"></i>
                    Update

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