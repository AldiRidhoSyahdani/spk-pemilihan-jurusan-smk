@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h4 class="mb-0 fw-bold"><i class="bi bi-pencil-square text-primary me-2"></i>Manajemen Nilai Siswa</h4>
            <p class="text-muted small mb-0 mt-1">Input nilai Akademik (C2), Prestasi (C3), dan Ekstrakurikuler (C6) untuk setiap siswa.</p>
        </div>
        <a href="{{ route('admin.saw.proses') }}" class="btn btn-success rounded-3 fw-semibold px-4">
            <i class="bi bi-calculator me-1"></i> Hitung SAW
        </a>
    </div>

    <div class="card-body">
        {{-- Form Search & Filter --}}
        <form method="GET" action="{{ route('admin.nilai.index') }}" class="row g-2 mb-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label small fw-semibold text-muted mb-1">Cari Nama Siswa</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control"
                           placeholder="Ketik nama siswa..."
                           value="{{ $search ?? '' }}">
                </div>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted mb-1">Filter Kelas</label>
                <select name="kelas" class="form-select">
                    <option value="">Semua Kelas</option>
                    @foreach(['9A','9B','9C','9D','9E','9F','9G','9H','9I','9J','9K'] as $k)
                        <option value="{{ $k }}" {{ ($kelas ?? '') == $k ? 'selected' : '' }}>
                            {{ $k }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-auto d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search me-1"></i>Cari
                </button>
                <a href="{{ route('admin.nilai.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                </a>
            </div>
        </form>


        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>

                        <th class="text-center">C1 Minat</th>
                        <th class="text-center">C2 Akademik</th>
                        <th class="text-center">C3 Prestasi</th>
                        <th class="text-center">C4 Lingkungan</th>
                        <th class="text-center">C5 Guru</th>
                        <th class="text-center">C6 Ekskul</th>
                        <th class="text-center" width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($siswa as $s)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $s->nama }}</td>
                        <td>{{ $s->kelas }}</td>

                        <td class="text-center">
                            <span class="{{ $s->penilaian && $s->penilaian->minat > 0 ? 'text-primary fw-bold' : 'text-muted' }}">
                                {{ $s->penilaian ? $s->penilaian->minat : '-' }}
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="{{ $s->penilaian && $s->penilaian->akademik > 0 ? 'text-success fw-bold' : 'text-danger' }}">
                                {{ $s->penilaian ? $s->penilaian->akademik : '0' }}
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="{{ $s->penilaian && $s->penilaian->prestasi > 0 ? 'text-success fw-bold' : 'text-danger' }}">
                                {{ $s->penilaian ? $s->penilaian->prestasi : '0' }}
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="{{ $s->penilaian && $s->penilaian->lingkungan > 0 ? 'text-primary fw-bold' : 'text-muted' }}">
                                {{ $s->penilaian ? $s->penilaian->lingkungan : '-' }}
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="{{ $s->penilaian && $s->penilaian->penilaian_guru > 0 ? 'text-warning fw-bold' : 'text-danger' }}">
                                {{ $s->penilaian ? $s->penilaian->penilaian_guru : '0' }}
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="{{ $s->penilaian && $s->penilaian->ekstrakurikuler > 0 ? 'text-success fw-bold' : 'text-danger' }}">
                                {{ $s->penilaian ? $s->penilaian->ekstrakurikuler : '0' }}
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.nilai.input', $s->id_siswa) }}" class="btn btn-primary btn-sm rounded-3">
                                <i class="bi bi-pencil"></i> Input
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="11" class="text-center py-4 text-muted">
                            <i class="bi bi-info-circle fs-3 d-block mb-2"></i>
                            Belum ada data siswa.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
