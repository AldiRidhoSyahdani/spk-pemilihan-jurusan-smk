@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0 fw-bold">
            <i class="bi bi-person-fill text-primary me-2"></i>
            Data Siswa
        </h4>

        <a href="{{ route('siswa.create') }}"
           class="btn btn-primary btn-sm rounded-3">
            <i class="bi bi-plus-circle me-1"></i>
            Tambah Siswa
        </a>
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
        <form method="GET" action="{{ route('siswa.index') }}" class="row g-2 mb-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label small fw-semibold text-muted mb-1">Cari Siswa</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control"
                           placeholder="Nama, NISN, Username..."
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
                <a href="{{ route('siswa.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                </a>
            </div>
        </form>


        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle">

                <thead class="table-dark">
                    <tr>
                        <th width="60">No</th>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>Jenis Kelamin</th>
                        <th>Kelas</th>
                        <th>Username</th>
                        <th width="180" class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($siswa as $item)

                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td class="font-monospace">
                            {{ $item->nis }}
                        </td>

                        <td class="fw-semibold">
                            {{ $item->nama }}
                        </td>

                        <td>
                            {{ $item->jk == 'L' ? 'Laki-laki' : 'Perempuan' }}
                        </td>

                        <td>
                            <span class="badge bg-primary">
                                {{ $item->kelas }}
                            </span>
                        </td>

                        <td class="font-monospace">
                            {{ $item->username }}
                        </td>

                        <td class="text-center">

                            <a href="{{ route('siswa.edit', $item->id_siswa) }}"
                               class="btn btn-warning btn-sm rounded-3">
                                <i class="bi bi-pencil-square"></i>
                                Edit
                            </a>

                            <form action="{{ route('siswa.destroy', $item->id_siswa) }}"
                                  method="POST"
                                  class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button type="button"
                                        class="btn btn-danger btn-sm rounded-3"
                                        data-confirm="Data siswa {{ $item->nama }} beserta seluruh data terkait akan dihapus permanen."
                                        data-title="Hapus Data Siswa?"
                                        data-icon="warning"
                                        data-confirm-text="<i class='bi bi-trash me-1'></i> Ya, Hapus">

                                    <i class="bi bi-trash"></i>
                                </button>

                            </form>

                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="7"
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