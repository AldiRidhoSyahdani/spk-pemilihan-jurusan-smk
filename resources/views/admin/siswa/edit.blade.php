@extends('layouts.app')

@section('content')

<div class="card mt-3">

    <div class="card-header">
        <h4>Edit Siswa</h4>
    </div>

    <div class="card-body">

        <form action="{{ route('siswa.update',$siswa->id_siswa) }}"
              method="POST" novalidate>

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>NIS</label>
                <input type="text"
                       name="nis"
                       value="{{ old('nis', $siswa->nis) }}"
                       class="form-control @error('nis') is-invalid @enderror">
                @error('nis')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="mb-3">
                <label>Nama</label>
                <input type="text"
                       name="nama"
                       value="{{ old('nama', $siswa->nama) }}"
                       class="form-control @error('nama') is-invalid @enderror">
                @error('nama')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="mb-3">
                <label>Jenis Kelamin</label>
                <select name="jk"
                        class="form-control @error('jk') is-invalid @enderror">
                    <option value="L"
                        {{ old('jk', $siswa->jk) == 'L' ? 'selected' : '' }}>
                        Laki-laki
                    </option>
                    <option value="P"
                        {{ old('jk', $siswa->jk) == 'P' ? 'selected' : '' }}>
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
                <label>Kelas</label>
                <select name="kelas" class="form-control @error('kelas') is-invalid @enderror" required>
                    @foreach(['9A','9B','9C','9D','9E','9F','9G','9H','9I','9J','9K'] as $kelas)
                        <option value="{{ $kelas }}"
                            {{ old('kelas', $siswa->kelas) == $kelas ? 'selected' : '' }}>
                            {{ $kelas }}
                        </option>
                    @endforeach
                </select>
                @error('kelas')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="mb-3">
                <label>Username</label>
                <input type="text"
                       name="username"
                       value="{{ old('username', $siswa->username) }}"
                       class="form-control"
                       readonly>
            </div>

            <div class="mb-3">
                <label>Password Baru</label>
                <input type="password"
                       name="password"
                       class="form-control @error('password') is-invalid @enderror">
                @error('password')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror

                <small class="text-muted">
                    Kosongkan jika tidak ingin mengganti password
                </small>
            </div>

            <button type="submit"
                    class="btn btn-primary">
                Update
            </button>

            <a href="{{ route('siswa.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

@endsection