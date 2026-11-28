@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-white border-bottom py-3">
        <h4 class="mb-0 fw-bold text-dark"><i class="bi bi-pencil-square text-primary me-2"></i>Edit Sekolah</h4>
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

        <form action="{{ route('sekolah.update', $sekolah->id_sekolah) }}" method="POST" novalidate>
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nama_sekolah" class="form-label fw-semibold">Nama Sekolah</label>
                <input type="text" name="nama_sekolah" id="nama_sekolah" class="form-control @error('nama_sekolah') is-invalid @enderror" value="{{ old('nama_sekolah', $sekolah->nama_sekolah) }}" placeholder="Contoh: SMK Negeri 1 Kota Cirebon" required>
                @error('nama_sekolah')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="alamat" class="form-label fw-semibold">Alamat Sekolah</label>
                <textarea name="alamat" id="alamat" class="form-control @error('alamat') is-invalid @enderror" rows="3" placeholder="Masukkan alamat lengkap sekolah..." required>{{ old('alamat', $sekolah->alamat) }}</textarea>
                @error('alamat')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold d-block">Jurusan Tersedia di Sekolah Ini</label>
                <div class="p-3 bg-light rounded-4 border">
                    <div class="row">
                        @forelse($jurusan as $jur)
                            <div class="col-md-4 mb-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="jurusans[]" value="{{ $jur->id_jurusan }}" id="jur_{{ $jur->id_jurusan }}" {{ in_array($jur->id_jurusan, $selectedJurusans) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-medium text-dark" for="jur_{{ $jur->id_jurusan }}">
                                        {{ $jur->nama_jurusan }} <span class="badge bg-secondary font-monospace ms-1" style="font-size:0.75rem">{{ $jur->kode_jurusan }}</span>
                                    </label>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-muted small italic">Belum ada data jurusan yang dapat dihubungkan.</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary rounded-3 px-4">
                    <i class="bi bi-save me-1"></i> Update
                </button>
                <a href="{{ route('sekolah.index') }}" class="btn btn-secondary rounded-3 px-4 ms-1">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
