@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
        <h4 class="mb-0 fw-bold text-dark"><i class="bi bi-building text-primary me-2"></i>Data Sekolah</h4>
        <a href="{{ route('sekolah.create') }}" class="btn btn-primary btn-sm rounded-3">
            <i class="bi bi-plus-circle me-1"></i> Tambah Sekolah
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
        <form method="GET" action="{{ route('sekolah.index') }}" class="row g-2 mb-3 align-items-end">
            <div class="col-md-6">
                <label class="form-label small fw-semibold text-muted mb-1">Cari Sekolah</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control"
                           placeholder="Nama Sekolah atau Alamat..."
                           value="{{ $search ?? '' }}">
                </div>
            </div>
            <div class="col-md-auto d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search me-1"></i>Cari
                </button>
                <a href="{{ route('sekolah.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                </a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle">
                <thead>
                    <tr>
                        <th width="80">No</th>
                        <th>Nama Sekolah</th>
                        <th>Alamat</th>
                        <th>Jurusan Tersedia</th>
                        <th width="180" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sekolah as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-semibold text-dark">{{ $item->nama_sekolah }}</td>
                        <td class="small text-muted">{{ $item->alamat }}</td>
                        <td>
                            @forelse($item->jurusans as $jur)
                                <span class="badge bg-secondary mb-1 me-1 font-monospace">
                                    {{ $jur->kode_jurusan }}
                                </span>
                            @empty
                                <span class="text-muted small italic">Tidak ada jurusan</span>
                            @endforelse
                        </td>
                        <td class="text-center">
                            <a href="{{ route('sekolah.edit', $item->id_sekolah) }}" class="btn btn-warning btn-sm me-1 rounded-3">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                            <form action="{{ route('sekolah.destroy', $item->id_sekolah) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-danger btn-sm rounded-3"
                                    data-confirm="{{ $item->nama_sekolah }} akan dihapus beserta seluruh data jurusan yang terhubung."
                                    data-title="Hapus Data Sekolah?"
                                    data-icon="warning"
                                    data-confirm-text="<i class='bi bi-trash me-1'></i> Ya, Hapus">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">
                            <i class="bi bi-info-circle fs-3 d-block mb-2"></i>
                            Belum ada data sekolah.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
