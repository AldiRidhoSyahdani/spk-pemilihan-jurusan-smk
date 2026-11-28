@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0 rounded-3">
    <div class="card-header bg-white py-3 border-bottom-0">
        <h4 class="mb-0 fw-bold text-dark"><i class="bi bi-pencil-square text-primary me-2"></i>Input Penilaian Siswa</h4>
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

        <form action="{{ route('admin.nilai.simpan', $siswa->id_siswa) }}" method="POST" novalidate>
            @csrf

            <!-- Nama Siswa -->
            <div class="mb-4">
                <label class="form-label fw-bold text-secondary text-uppercase mb-1">Nama Siswa</label>
                <input type="text" class="form-control bg-light fw-semibold fs-5 text-dark" value="{{ $siswa->nama }}" readonly disabled>
                <div class="form-text text-muted">Kelas: {{ $siswa->kelas }} | NIS: {{ $siswa->nis }}</div>
            </div>

            <!-- Minat -->
            <div class="mb-4">
                <label for="minat" class="form-label fw-bold"><i class="bi bi-heart text-primary me-1"></i> Minat (C1)</label>
                <input type="number" name="minat" id="minat" class="form-control @error('minat') is-invalid @enderror"
                       min="0" max="100" step="0.01"
                       value="{{ old('minat', $penilaian ? $penilaian->minat : '0') }}"
                       placeholder="Nilai minat (0–100)" required>
                @error('minat')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
                <div class="form-text text-muted">Nilai berasal dari hasil kuesioner siswa. Admin diperbolehkan mengubah nilainya apabila diperlukan (0–100).</div>
            </div>

            <!-- Nilai Akademik -->
            <div class="mb-4">
                <label for="akademik" class="form-label fw-bold"><i class="bi bi-book text-success me-1"></i> Nilai Akademik (C2)</label>
                <input type="number" name="akademik" id="akademik" class="form-control @error('akademik') is-invalid @enderror"
                       min="0" max="100" step="0.01"
                       value="{{ old('akademik', $penilaian ? $penilaian->akademik : '') }}"
                       placeholder="Nilai akademik (0–100)" required>
                @error('akademik')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
                <div class="form-text text-muted">Menggunakan nilai rapor Kelas IX Semester 2 (0–100).</div>
            </div>

            <!-- Prestasi -->
            @php
                $selectedPrestasi = old('prestasi', ($penilaian ? ($penilaian->prestasi == 100 ? 'Ya' : ($penilaian->prestasi == 50 ? 'Tidak' : '')) : ''));
            @endphp
            <div class="mb-4">
                <label class="form-label fw-bold"><i class="bi bi-trophy text-warning me-1"></i> Prestasi (C3)</label>
                <div>
                    <div class="form-check mb-2">
                        <input class="form-check-input @error('prestasi') is-invalid @enderror" type="radio" name="prestasi" id="prestasi_ya" value="Ya" {{ $selectedPrestasi === 'Ya' ? 'checked' : '' }} required>
                        <label class="form-check-label fw-medium" for="prestasi_ya">
                            Ya
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input @error('prestasi') is-invalid @enderror" type="radio" name="prestasi" id="prestasi_tidak" value="Tidak" {{ $selectedPrestasi === 'Tidak' ? 'checked' : '' }} required>
                        <label class="form-check-label fw-medium" for="prestasi_tidak">
                            Tidak
                        </label>
                    </div>
                </div>
                @error('prestasi')
                <div class="invalid-feedback d-block">
                    {{ $message }}
                </div>
                @enderror
                <div class="form-text text-muted">Ya = disimpan sebagai 100, Tidak = disimpan sebagai 50.</div>
            </div>

            <!-- Faktor Lingkungan -->
            <div class="mb-4">
                <label for="lingkungan" class="form-label fw-bold"><i class="bi bi-geo text-info me-1"></i> Faktor Lingkungan (C4)</label>
                <input type="number" name="lingkungan" id="lingkungan" class="form-control @error('lingkungan') is-invalid @enderror"
                       min="0" max="100" step="0.01"
                       value="{{ old('lingkungan', $penilaian ? $penilaian->lingkungan : '0') }}"
                       placeholder="Nilai faktor lingkungan (0–100)" required>
                @error('lingkungan')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
                <div class="form-text text-muted">Nilai berasal dari hasil kuesioner. Admin tetap dapat mengubah nilainya apabila diperlukan (0–100).</div>
            </div>

            <!-- Penilaian Guru -->
            <div class="mb-4">
                <label for="penilaian_guru" class="form-label fw-bold"><i class="bi bi-person-badge text-danger me-1"></i> Penilaian Guru (C5)</label>
                <input type="number" id="penilaian_guru" class="form-control bg-light"
                       value="{{ $penilaian ? $penilaian->penilaian_guru : '0' }}" readonly disabled>
                <div class="form-text text-muted">Tidak dapat diubah oleh Admin. Nilai berasal dari Guru (readonly).</div>
            </div>

            <!-- Ekstrakurikuler -->
            @php
                $selectedEkskul = old('ekstrakurikuler', ($penilaian ? ($penilaian->ekstrakurikuler == 100 ? 'Ya' : ($penilaian->ekstrakurikuler == 50 ? 'Tidak' : '')) : ''));
            @endphp
            <div class="mb-4">
                <label class="form-label fw-bold"><i class="bi bi-activity text-dark me-1"></i> Ekstrakurikuler (C6)</label>
                <div>
                    <div class="form-check mb-2">
                        <input class="form-check-input @error('ekstrakurikuler') is-invalid @enderror" type="radio" name="ekstrakurikuler" id="ekskul_ya" value="Ya" {{ $selectedEkskul === 'Ya' ? 'checked' : '' }} required>
                        <label class="form-check-label fw-medium" for="ekskul_ya">
                            Ya
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input @error('ekstrakurikuler') is-invalid @enderror" type="radio" name="ekstrakurikuler" id="ekskul_tidak" value="Tidak" {{ $selectedEkskul === 'Tidak' ? 'checked' : '' }} required>
                        <label class="form-check-label fw-medium" for="ekskul_tidak">
                            Tidak
                        </label>
                    </div>
                </div>
                @error('ekstrakurikuler')
                <div class="invalid-feedback d-block">
                    {{ $message }}
                </div>
                @enderror
                <div class="form-text text-muted">Ya = disimpan sebagai 100, Tidak = disimpan sebagai 50.</div>
            </div>

            <div class="d-flex gap-2 mt-4 pt-3 border-top">
                <button type="submit" class="btn btn-primary rounded-3 px-4 py-2 fw-semibold">
                    <i class="bi bi-save me-1"></i> Simpan
                </button>
                <a href="{{ route('admin.nilai.index') }}" class="btn btn-secondary rounded-3 px-4 py-2">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
