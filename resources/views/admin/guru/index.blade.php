@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0 fw-bold"><i class="bi bi-people-fill text-primary me-2"></i>Data Guru</h4>
        <a href="{{ route('guru.create') }}" class="btn btn-primary btn-sm rounded-3">
            <i class="bi bi-plus-circle me-1"></i> Tambah Guru
        </a>
    </div>

    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Form Search & Filter --}}
        <form method="GET" action="{{ route('guru.index') }}" class="row g-2 mb-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label small fw-semibold text-muted mb-1">Cari Guru</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control"
                           placeholder="Nama, NIP, Email, Username..."
                           value="{{ $search ?? '' }}">
                </div>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted mb-1">Filter Role</label>
                <select name="role" class="form-select">
                    <option value="">Semua Role</option>
                    <option value="Guru BK"    {{ ($role ?? '') == 'Guru BK'    ? 'selected' : '' }}>Guru BK</option>
                    <option value="Wali Kelas" {{ ($role ?? '') == 'Wali Kelas' ? 'selected' : '' }}>Wali Kelas</option>
                </select>
            </div>
            <div class="col-md-auto d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search me-1"></i>Cari
                </button>
                <a href="{{ route('guru.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                </a>
            </div>
        </form>


        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>NIP</th>
                        <th>JK</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Username</th>
                        <th class="text-center" width="180">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($guru as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $item->nama }}</td>
                        <td class="font-monospace small">{{ $item->nip }}</td>
                        <td>{{ $item->jk === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                        <td class="small">{{ $item->email }}</td>
                        <td>
                            <span class="badge {{ $item->role === 'Guru BK' ? 'bg-primary' : 'bg-success' }} px-2 py-1">
                                {{ $item->role }}
                            </span>
                        </td>
                        <td class="font-monospace small">{{ $item->username }}</td>
                        <td class="text-center">
                            <a href="{{ route('guru.edit', $item->id_guru) }}" class="btn btn-warning btn-sm me-1 rounded-3">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                            <form action="{{ route('guru.destroy', $item->id_guru) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-danger btn-sm rounded-3"
                                    data-confirm="Data guru {{ $item->nama }} akan dihapus secara permanen."
                                    data-title="Hapus Data Guru?"
                                    data-icon="warning"
                                    data-confirm-text="<i class='bi bi-trash me-1'></i> Ya, Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">
                            <i class="bi bi-info-circle fs-3 d-block mb-2"></i>
                            Belum ada data guru.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection