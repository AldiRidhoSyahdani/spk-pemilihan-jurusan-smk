@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">

    {{-- Welcome Banner --}}
    <div class="card border-0 shadow-sm mb-4 rounded-4 text-white" style="background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);">
        <div class="card-body p-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2 class="fw-bold mb-1">Dashboard Administrator</h2>
                    <p class="opacity-90 mb-0 small">
                        Sistem Rekomendasi Pemilihan Jurusan SMK — 
                        <strong>SMP Negeri 6 Kota Cirebon</strong>
                    </p>
                    <p class="opacity-75 mb-0 small mt-1">Metode: Analytical Hierarchy Process (AHP) &amp; Simple Additive Weighting (SAW)</p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <span class="badge bg-white text-primary px-3 py-2 fs-6 fw-bold">Admin Panel</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card h-100 border-0 shadow-sm rounded-4">
                <div class="card-body text-center p-4">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:60px;height:60px;background:linear-gradient(135deg,#4f46e5,#6366f1);">
                        <i class="bi bi-people-fill text-white fs-4"></i>
                    </div>
                    <h2 class="fw-bold mb-0 text-dark">{{ $stats['guru'] }}</h2>
                    <p class="text-muted small mb-0">Total Guru</p>
                    <a href="{{ route('guru.index') }}" class="stretched-link"></a>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card h-100 border-0 shadow-sm rounded-4">
                <div class="card-body text-center p-4">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:60px;height:60px;background:linear-gradient(135deg,#059669,#10b981);">
                        <i class="bi bi-person-fill text-white fs-4"></i>
                    </div>
                    <h2 class="fw-bold mb-0 text-dark">{{ $stats['siswa'] }}</h2>
                    <p class="text-muted small mb-0">Total Siswa</p>
                    <a href="{{ route('siswa.index') }}" class="stretched-link"></a>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card h-100 border-0 shadow-sm rounded-4">
                <div class="card-body text-center p-4">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:60px;height:60px;background:linear-gradient(135deg,#d97706,#f59e0b);">
                        <i class="bi bi-mortarboard text-white fs-4"></i>
                    </div>
                    <h2 class="fw-bold mb-0 text-dark">{{ $stats['jurusan'] }}</h2>
                    <p class="text-muted small mb-0">Data Jurusan</p>
                    <a href="{{ route('jurusan.index') }}" class="stretched-link"></a>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card h-100 border-0 shadow-sm rounded-4">
                <div class="card-body text-center p-4">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:60px;height:60px;background:linear-gradient(135deg,#dc2626,#ef4444);">
                        <i class="bi bi-list-task text-white fs-4"></i>
                    </div>
                    <h2 class="fw-bold mb-0 text-dark">{{ $stats['kriteria'] }}</h2>
                    <p class="text-muted small mb-0">Data Kriteria</p>
                    <a href="{{ route('kriteria.index') }}" class="stretched-link"></a>
                </div>
            </div>
        </div>
    </div>

    {{-- Alur Proses --}}
    <div class="card shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold"><i class="bi bi-diagram-3 text-primary me-2"></i>Status Alur Proses Sistem Rekomendasi</h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                {{-- Step 1 AHP --}}
                <div class="col-md-4">
                    <div class="p-4 rounded-4 border h-100 {{ $stats['ahp_done'] ? 'border-success' : 'border-warning' }}">
                        <div class="d-flex align-items-center mb-3">
                            <span class="badge {{ $stats['ahp_done'] ? 'bg-success' : 'bg-warning text-dark' }} me-2">
                                Langkah 1
                            </span>
                            <span class="fw-bold small text-uppercase">AHP — Bobot Kriteria</span>
                        </div>
                        <p class="small text-muted mb-3">Masukkan nilai perbandingan berpasangan kriteria untuk menghasilkan bobot AHP yang konsisten (CR &lt; 0.1).</p>
                        @if($stats['ahp_done'])
                            <span class="badge bg-success px-3 py-2"><i class="bi bi-check-circle me-1"></i>Selesai</span>
                        @else
                            <a href="{{ route('admin.ahp.index') }}" class="btn btn-warning btn-sm rounded-3 fw-semibold">
                                <i class="bi bi-arrow-right me-1"></i> Mulai Perhitungan AHP
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Step 2 Input Nilai --}}
                <div class="col-md-4">
                    <div class="p-4 rounded-4 border h-100">
                        <div class="d-flex align-items-center mb-3">
                            <span class="badge bg-primary me-2">Langkah 2</span>
                            <span class="fw-bold small text-uppercase">Input Nilai Siswa</span>
                        </div>
                        <p class="small text-muted mb-3">Siswa mengisi kuesioner minat & lingkungan. Guru mengisi penilaian guru. Admin mengisi nilai akademik, prestasi, dan ekskul.</p>
                        <a href="{{ route('admin.nilai.index') }}" class="btn btn-primary btn-sm rounded-3 fw-semibold">
                            <i class="bi bi-pencil-square me-1"></i> Kelola Nilai
                        </a>
                    </div>
                </div>

                {{-- Step 3 SAW --}}
                <div class="col-md-4">
                    <div class="p-4 rounded-4 border h-100 {{ $stats['saw_done'] ? 'border-success' : '' }}">
                        <div class="d-flex align-items-center mb-3">
                            <span class="badge {{ $stats['saw_done'] ? 'bg-success' : 'bg-secondary' }} me-2">Langkah 3</span>
                            <span class="fw-bold small text-uppercase">SAW — Hasil Rekomendasi</span>
                        </div>
                        <p class="small text-muted mb-3">Jalankan perhitungan SAW untuk menghitung nilai preferensi dan ranking rekomendasi jurusan setiap siswa.</p>
                        @if($stats['saw_done'])
                            <a href="{{ route('admin.saw.hasil') }}" class="btn btn-success btn-sm rounded-3 fw-semibold">
                                <i class="bi bi-eye me-1"></i> Lihat Hasil
                            </a>
                        @else
                            <a href="{{ route('admin.nilai.index') }}" class="btn btn-secondary btn-sm rounded-3 fw-semibold">
                                <i class="bi bi-calculator me-1"></i> Hitung SAW
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Links --}}
    <div class="card shadow-sm rounded-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold"><i class="bi bi-lightning-charge text-warning me-2"></i>Akses Cepat</h5>
        </div>
        <div class="card-body">
            <div class="row g-2">
                <div class="col-6 col-md-2">
                    <a href="{{ route('guru.index') }}" class="btn btn-outline-primary rounded-3 w-100 py-2 text-center d-block text-decoration-none">
                        <i class="bi bi-people-fill d-block fs-4 mb-1"></i>
                        <span class="small">Data Guru</span>
                    </a>
                </div>
                <div class="col-6 col-md-2">
                    <a href="{{ route('siswa.index') }}" class="btn btn-outline-success rounded-3 w-100 py-2 text-center d-block text-decoration-none">
                        <i class="bi bi-person-fill d-block fs-4 mb-1"></i>
                        <span class="small">Data Siswa</span>
                    </a>
                </div>
                <div class="col-6 col-md-2">
                    <a href="{{ route('admin.ahp.index') }}" class="btn btn-outline-warning rounded-3 w-100 py-2 text-center d-block text-decoration-none">
                        <i class="bi bi-bar-chart-steps d-block fs-4 mb-1"></i>
                        <span class="small">Perband. AHP</span>
                    </a>
                </div>
                <div class="col-6 col-md-2">
                    <a href="{{ route('admin.ahp.bobot') }}" class="btn btn-outline-info rounded-3 w-100 py-2 text-center d-block text-decoration-none">
                        <i class="bi bi-award-fill d-block fs-4 mb-1"></i>
                        <span class="small">Bobot AHP</span>
                    </a>
                </div>
                <div class="col-6 col-md-2">
                    <a href="{{ route('admin.saw.hasil') }}" class="btn btn-outline-danger rounded-3 w-100 py-2 text-center d-block text-decoration-none">
                        <i class="bi bi-file-bar-graph d-block fs-4 mb-1"></i>
                        <span class="small">Hasil SAW</span>
                    </a>
                </div>
                <div class="col-6 col-md-2">
                    <a href="{{ route('admin.saw.cetak') }}" target="_blank" class="btn btn-outline-secondary rounded-3 w-100 py-2 text-center d-block text-decoration-none">
                        <i class="bi bi-printer d-block fs-4 mb-1"></i>
                        <span class="small">Cetak Laporan</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection