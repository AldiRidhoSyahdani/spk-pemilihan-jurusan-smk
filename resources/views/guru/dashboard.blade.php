@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-4 text-white" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%);">
            <div class="card-body p-4">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2 class="fw-bold mb-1">Selamat Datang, {{ session('nama') }}!</h2>
                        <p class="opacity-90 mb-1">
                            Role: <strong>{{ session('guru_role') }}</strong>
                        </p>
                        <p class="opacity-75 small mb-0">Panel Guru — Sistem Rekomendasi Pemilihan Jurusan SMK</p>
                    </div>
                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                        <div class="d-inline-block text-center p-3 rounded-4" style="background: rgba(255,255,255,0.15);">
                            <span class="d-block fs-1 fw-bold">{{ $jumlah_siswa }}</span>
                            <span class="small opacity-90">Siswa Bimbingan</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold"><i class="bi bi-person-workspace text-success me-2"></i>Daftar Siswa Bimbingan</h5>
        <a href="{{ route('guru.siswa') }}" class="btn btn-success btn-sm rounded-3">Lihat Semua</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th class="text-center">Status Kuesioner</th>
                        <th class="text-center">Status Nilai Guru</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($siswa as $s)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="font-monospace small">{{ $s->nis }}</td>
                        <td class="fw-semibold">{{ $s->nama }}</td>
                        <td>{{ $s->kelas }}</td>
                        <td class="text-center">
                            @if($s->penilaian && $s->penilaian->minat > 0)
                                <span class="badge bg-success">Sudah Isi</span>
                            @else
                                <span class="badge bg-warning text-dark">Belum Isi</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($s->penilaian && $s->penilaian->penilaian_guru > 0)
                                <span class="badge bg-success">{{ $s->penilaian->penilaian_guru }}</span>
                            @else
                                <span class="badge bg-danger">Belum Dinilai</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('guru.penilaian.create', $s->id_siswa) }}" class="btn btn-success btn-sm rounded-3">
                                <i class="bi bi-pencil-square"></i> Nilai
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            <i class="bi bi-info-circle fs-3 d-block mb-2"></i>
                            Belum ada siswa bimbingan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection