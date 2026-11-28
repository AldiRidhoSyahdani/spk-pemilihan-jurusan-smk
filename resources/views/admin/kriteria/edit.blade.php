@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h4 class="mb-0 fw-bold"><i class="bi bi-pencil-square text-primary me-2"></i>Edit Kriteria</h4>
    </div>

    <div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form action="{{ route('kriteria.update', $kriteria->id_kriteria) }}" method="POST" novalidate>
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="kode_kriteria" class="form-label fw-medium">Kode Kriteria</label>
                <input type="text" name="kode_kriteria" id="kode_kriteria" class="form-control @error('kode_kriteria') is-invalid @enderror" value="{{ old('kode_kriteria', $kriteria->kode_kriteria) }}" placeholder="Contoh: C1, C2" required>
                @error('kode_kriteria')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="nama_kriteria" class="form-label fw-medium">Nama Kriteria</label>
                <input type="text" name="nama_kriteria" id="nama_kriteria" class="form-control @error('nama_kriteria') is-invalid @enderror" value="{{ old('nama_kriteria', $kriteria->nama_kriteria) }}" placeholder="Contoh: Minat, Nilai Akademik" required>
                @error('nama_kriteria')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="atribut" class="form-label fw-medium">Atribut Kriteria</label>
                <select name="atribut" id="atribut" class="form-select @error('atribut') is-invalid @enderror" required>
                    <option value="benefit" {{ old('atribut', $kriteria->atribut) === 'benefit' ? 'selected' : '' }}>Benefit</option>
                    <option value="cost" {{ old('atribut', $kriteria->atribut) === 'cost' ? 'selected' : '' }}>Cost</option>
                </select>
                @error('atribut')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="keterangan" class="form-label fw-medium">Keterangan</label>
                <textarea name="keterangan" id="keterangan" class="form-control @error('keterangan') is-invalid @enderror" rows="4" placeholder="Keterangan singkat mengenai kriteria...">{{ old('keterangan', $kriteria->keterangan) }}</textarea>
                @error('keterangan')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary rounded-3 px-4">
                    <i class="bi bi-save me-1"></i> Update
                </button>
                <a href="{{ route('kriteria.index') }}" class="btn btn-secondary rounded-3 px-4 ms-1">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
