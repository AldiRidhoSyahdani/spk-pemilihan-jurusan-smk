@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0 fw-bold"><i class="bi bi-list-task text-primary me-2"></i>Data Kriteria</h4>
        <a href="{{ route('kriteria.create') }}" class="btn btn-primary btn-sm rounded-3">
            <i class="bi bi-plus-circle me-1"></i> Tambah Kriteria
        </a>
    </div>

    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Form Search --}}
        <form method="GET" action="{{ route('kriteria.index') }}" class="row g-2 mb-3 align-items-end">
            <div class="col-md-6">
                <label class="form-label small fw-semibold text-muted mb-1">Cari Kriteria</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control"
                           placeholder="Kode Kriteria, Nama Kriteria, atau Keterangan..."
                           value="{{ $search ?? '' }}">
                </div>
            </div>
            <div class="col-md-auto d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search me-1"></i>Cari
                </button>
                <a href="{{ route('kriteria.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                </a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle">
                <thead>
                    <tr>
                        <th width="80">No</th>
                        <th>Kode Kriteria</th>
                        <th>Nama Kriteria</th>
                        <th>Atribut</th>
                        <th>Keterangan</th>
                        <th width="180" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kriteria as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><span class="badge bg-secondary font-monospace">{{ $item->kode_kriteria }}</span></td>
                        <td class="fw-semibold">{{ $item->nama_kriteria }}</td>
                        <td>
                            <span class="badge {{ $item->atribut === 'benefit' ? 'bg-success' : 'bg-warning' }} text-uppercase">
                                {{ $item->atribut }}
                            </span>
                        </td>
                        <td class="text-muted small">{{ $item->keterangan ?? '-' }}</td>
                        <td class="text-center">
                            <a href="{{ route('kriteria.edit', $item->id_kriteria) }}" class="btn btn-warning btn-sm me-1 rounded-3">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                            <form action="{{ route('kriteria.destroy', $item->id_kriteria) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-danger btn-sm rounded-3"
                                    data-confirm="Kriteria {{ $item->nama_kriteria }} ({{ $item->kode_kriteria }}) akan dihapus permanen."
                                    data-title="Hapus Data Kriteria?"
                                    data-icon="warning"
                                    data-confirm-text="<i class='bi bi-trash me-1'></i> Ya, Hapus">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            <i class="bi bi-info-circle fs-3 d-block mb-2"></i>
                            Belum ada data kriteria.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
