@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0 rounded-3">
    <div class="card-header bg-white py-3 border-bottom-0">
        <h4 class="mb-0 fw-bold text-dark"><i class="bi bi-pencil-square text-success me-2"></i>Penilaian Guru</h4>
    </div>
    <div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger rounded-3">
                <ul class="mb-0">
                    @foreach($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row">
            <div class="col-md-6">
                <!-- Data Nilai Saat Ini (Read-Only) -->
                <div class="p-4 bg-light rounded-4 mb-4">
                    <h6 class="fw-bold mb-3 text-muted text-uppercase small">Data Siswa & Nilai Lain</h6>
                    <div class="mb-3">
                        <span class="d-block small text-muted mb-1">Nama Siswa</span>
                        <strong class="fs-5 text-dark">{{ $siswa->nama }}</strong>
                        <span class="d-block text-muted small mt-1">Kelas: {{ $siswa->kelas }} | NIS: {{ $siswa->nis }}</span>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <div class="p-3 bg-white rounded-3 text-center border">
                                <span class="d-block small text-muted mb-1">Minat (C1)</span>
                                <span class="fw-bold fs-5 text-primary">{{ $penilaian ? $penilaian->minat : '-' }}</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 bg-white rounded-3 text-center border">
                                <span class="d-block small text-muted mb-1">Akademik (C2)</span>
                                <span class="fw-bold fs-5 text-success">{{ $penilaian ? $penilaian->akademik : '-' }}</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 bg-white rounded-3 text-center border">
                                <span class="d-block small text-muted mb-1">Prestasi (C3)</span>
                                <span class="fw-bold fs-5 text-info">{{ $penilaian ? $penilaian->prestasi : '-' }}</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 bg-white rounded-3 text-center border">
                                <span class="d-block small text-muted mb-1">Lingkungan (C4)</span>
                                <span class="fw-bold fs-5 text-secondary">{{ $penilaian ? $penilaian->lingkungan : '-' }}</span>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="p-3 bg-white rounded-3 text-center border">
                                <span class="d-block small text-muted mb-1">Ekskul (C6)</span>
                                <span class="fw-bold fs-5 text-dark">{{ $penilaian ? $penilaian->ekstrakurikuler : '-' }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Penilaian Guru (C5) -->
                <form action="{{ route('guru.penilaian.store', $siswa->id_siswa) }}" method="POST" novalidate>
                    @csrf

                    <div class="mb-4">
                        <label class="form-label fw-bold d-block mb-3">
                            <i class="bi bi-star-fill text-warning me-1"></i> Penilaian Guru (C5)
                        </label>
                        @php
                            $selectedPenilaianGuru = old('penilaian_guru', $penilaian ? $penilaian->penilaian_guru : '');
                        @endphp
                        <div class="d-flex flex-column gap-2">
                            @foreach([1, 2, 3, 4, 5] as $val)
                                <div class="form-check">
                                    <input class="form-check-input @error('penilaian_guru') is-invalid @enderror" type="radio" name="penilaian_guru" id="guru_val_{{ $val }}" value="{{ $val }}"
                                        {{ $selectedPenilaianGuru == $val ? 'checked' : '' }} required>
                                    <label class="form-check-label fw-medium" for="guru_val_{{ $val }}">
                                        {{ $val }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        @error('penilaian_guru')
                        <div class="invalid-feedback d-block">
                            {{ $message }}
                        </div>
                        @enderror
                        <div class="form-text text-muted">Pilih satu nilai berdasarkan skala Likert 1 sampai 5.</div>
                    </div>

                    <div class="d-flex gap-2 mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-success rounded-3 px-4 py-2 fw-semibold">
                            <i class="bi bi-save me-1"></i> Simpan Penilaian
                        </button>
                        <a href="{{ route('guru.siswa') }}" class="btn btn-secondary rounded-3 px-4 py-2">
                            Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
