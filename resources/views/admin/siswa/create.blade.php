@extends('layouts.app')

@section('content')

<div class="card mt-3">

    <div class="card-header">
        <h4>Tambah Siswa</h4>
    </div>

    <div class="card-body">

        <form action="{{ route('siswa.store') }}"
              method="POST" novalidate>

            @csrf
            
            <div class="mb-3">
                <label>NIS</label>
                <input type="text"
                    name="nis"
                    id="nis"
                    class="form-control @error('nis') is-invalid @enderror"
                    value="{{ old('nis') }}">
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
                       class="form-control @error('nama') is-invalid @enderror"
                       value="{{ old('nama') }}">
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
                <label>Kelas</label>
                <select name="kelas" class="form-control @error('kelas') is-invalid @enderror" required>
                    <option value="">-- Pilih Kelas --</option>
                    @foreach(['9A','9B','9C','9D','9E','9F','9G','9H','9I','9J','9K'] as $kelas)
                        <option value="{{ $kelas }}" {{ old('kelas') == $kelas ? 'selected' : '' }}>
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
                    id="username"
                    class="form-control"
                    value="{{ old('nis') }}"
                    readonly>
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="password"
                       name="password"
                       class="form-control @error('password') is-invalid @enderror">
                @error('password')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <button type="submit"
                    class="btn btn-success">
                Simpan
            </button>

            <a href="{{ route('siswa.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

<script>
document.getElementById('nis').addEventListener('input', function() {
    document.getElementById('username').value = this.value;
});
</script>

@endsection