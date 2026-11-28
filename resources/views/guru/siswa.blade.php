@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h4 class="mb-0 fw-bold">
    <i class="bi bi-person-workspace text-success me-2"></i>
    Data Siswa

    @if(request('kelas'))
        <span class="badge bg-primary ms-2">
            Kelas {{ request('kelas') }}
        </span>
    @endif
</h4>
    </div>

    <div class="card-body">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                </button>
            </div>
        @endif

        {{-- Form Search & Filter --}}
        <form method="GET" action="{{ route('guru.siswa') }}" class="row g-2 mb-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label small fw-semibold text-muted mb-1">Cari Siswa</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control"
                           placeholder="Nama, NIS, Username..."
                           value="{{ $search ?? '' }}">
                </div>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted mb-1">Filter Kelas</label>
                <select name="kelas" class="form-select">
                    <option value="">Semua Kelas</option>
                    @foreach(['9A','9B','9C','9D','9E','9F','9G','9H','9I','9J','9K'] as $k)
                        <option value="{{ $k }}" {{ ($kelas ?? '') == $k ? 'selected' : '' }}>
                            Kelas {{ $k }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-auto d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-funnel me-1"></i>Filter
                </button>
                <a href="{{ route('guru.siswa') }}" class="btn btn-secondary">
                    Reset
                </a>
            </div>
        </form>
        <div class="table-responsive">

            <table class="table table-hover table-striped align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>JK</th>
                        <th>Kelas</th>

                        <th class="text-center">C1<br>Minat</th>
                        <th class="text-center">C2<br>Akademik</th>
                        <th class="text-center">C3<br>Prestasi</th>
                        <th class="text-center">C4<br>Lingkungan</th>
                        <th class="text-center">C5<br>Penilaian Guru</th>
                        <th class="text-center">C6<br>Ekskul</th>

                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($siswa as $s)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td class="font-monospace small">
                            {{ $s->nis }}
                        </td>

                        <td class="fw-semibold">
                            {{ $s->nama }}
                        </td>

                        <td>
                            {{ $s->jk === 'L' ? 'Laki-laki' : 'Perempuan' }}
                        </td>

                        <td>
                            <span class="badge bg-primary">
                                {{ $s->kelas }}
                            </span>
                        </td>

                        {{-- C1 --}}
                        <td class="text-center">
                            @if($s->penilaian)
                                <span class="fw-bold text-primary">
                                    {{ $s->penilaian->minat }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>

                        {{-- C2 --}}
                        <td class="text-center">
                            @if($s->penilaian)
                                <span class="fw-bold text-success">
                                    {{ $s->penilaian->akademik }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>

                        {{-- C3 --}}
                        <td class="text-center">
                            @if($s->penilaian)
                                <span class="fw-bold text-info">
                                    {{ $s->penilaian->prestasi }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>

                        {{-- C4 --}}
                        <td class="text-center">
                            @if($s->penilaian)
                                <span class="fw-bold text-secondary">
                                    {{ $s->penilaian->lingkungan }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>

                        {{-- C5 --}}
                        <td class="text-center">
                            @if($s->penilaian && $s->penilaian->penilaian_guru > 0)
                                <span class="fw-bold text-warning">
                                    {{ $s->penilaian->penilaian_guru }}
                                </span>
                            @else
                                <span class="badge bg-danger">
                                    Belum
                                </span>
                            @endif
                        </td>

                        {{-- C6 --}}
                        <td class="text-center">
                            @if($s->penilaian)
                                <span class="fw-bold text-dark">
                                    {{ $s->penilaian->ekstrakurikuler }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>

                        <td class="text-center">

                            <a href="{{ route('guru.penilaian.create', $s->id_siswa) }}"
                               class="btn btn-success btn-sm rounded-3">

                                <i class="bi bi-pencil-square"></i>
                                Nilai

                            </a>

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="12"
                            class="text-center py-4 text-muted">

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