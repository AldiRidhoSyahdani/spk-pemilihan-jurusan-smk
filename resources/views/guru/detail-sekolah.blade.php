@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex align-items-center gap-2 mb-3 small text-muted">
        <a href="{{ route('guru.rekomendasi', ['kelas' => $kelas]) }}" class="text-decoration-none text-muted">Hasil Rekomendasi</a>
        <span class="text-muted">›</span>
        <span class="fw-semibold text-primary">Detail Sekolah Rekomendasi</span>
    </div>

    {{-- Info Siswa Card --}}
    <div class="card shadow-sm border-0 mb-4 rounded-4" style="background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%); color: #fff;">
        <div class="card-body p-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <span class="badge bg-white bg-opacity-20 text-white px-3 py-1 rounded-pill mb-2">
                    <i class="bi bi-person-badge-fill me-1"></i> Data Siswa Bimbingan
                </span>
                <h3 class="fw-bold mb-1">{{ $siswa->nama }}</h3>
                <p class="mb-0 text-white-50">
                    <i class="bi bi-door-open me-1"></i> Kelas: <strong class="text-white">{{ $siswa->kelas }}</strong>
                    @if($siswa->nis)
                        <span class="mx-2">|</span> NIS: <strong class="text-white">{{ $siswa->nis }}</strong>
                    @endif
                </p>
            </div>
            <div>
                <a href="{{ route('guru.rekomendasi', ['kelas' => $kelas]) }}" class="btn btn-light rounded-3 fw-semibold text-primary px-4 shadow-sm">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Hasil Rekomendasi
                </a>
            </div>
        </div>
    </div>

    {{-- Detail 3 Rekomendasi Jurusan --}}
    @if($siswa->hasilRekomendasi->isEmpty())
        <div class="card shadow-sm border-0 text-center py-5 rounded-4">
            <div class="card-body">
                <i class="bi bi-info-circle fs-1 text-muted d-block mb-3"></i>
                <h4 class="fw-bold text-muted">Belum Ada Rekomendasi</h4>
                <p class="text-muted small">Siswa ini belum diproses dengan perhitungan SAW.</p>
                <a href="{{ route('guru.rekomendasi', ['kelas' => $kelas]) }}" class="btn btn-secondary rounded-3 mt-2">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach($siswa->hasilRekomendasi as $hr)
            @php
                $badgeStyle = [
                    1 => ['bg' => 'linear-gradient(135deg, #10b981, #059669)', 'icon' => 'bi-trophy-fill', 'title' => 'REKOMENDASI 1 (UTAMA)', 'emoji' => '🥇'],
                    2 => ['bg' => 'linear-gradient(135deg, #3b82f6, #2563eb)', 'icon' => 'bi-award-fill', 'title' => 'REKOMENDASI 2', 'emoji' => '🥈'],
                    3 => ['bg' => 'linear-gradient(135deg, #06b6d4, #0891b2)', 'icon' => 'bi-star-fill', 'title' => 'REKOMENDASI 3', 'emoji' => '🥉'],
                ][$hr->ranking] ?? ['bg' => 'linear-gradient(135deg, #6b7280, #4b5563)', 'icon' => 'bi-bookmark-fill', 'title' => 'REKOMENDASI ' . $hr->ranking, 'emoji' => '⭐'];
            @endphp
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden">
                    <div class="card-header py-3 text-white border-0" style="background: {{ $badgeStyle['bg'] }};">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold small text-uppercase tracking-wide">
                                <i class="bi {{ $badgeStyle['icon'] }} me-1"></i> {{ $badgeStyle['title'] }}
                            </span>
                            <span class="fs-4">{{ $badgeStyle['emoji'] }}</span>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <span class="badge bg-secondary font-monospace mb-1">{{ $hr->jurusan->kode_jurusan }}</span>
                            <h4 class="fw-bold text-dark mb-1">{{ $hr->jurusan->nama_jurusan }}</h4>
                            <p class="text-muted small mb-2">{{ $hr->jurusan->deskripsi }}</p>
                            <div class="p-2 rounded-3 bg-light d-flex justify-content-between align-items-center">
                                <span class="small text-muted fw-semibold">Nilai Preferensi SAW:</span>
                                <span class="fw-bold text-primary fs-5">{{ number_format($hr->nilai_preferensi, 4) }}</span>
                            </div>
                        </div>

                        <hr class="my-3 text-muted opacity-25">

                        <h6 class="fw-bold text-dark mb-3">
                            <i class="bi bi-building text-primary me-1"></i> Sekolah yang Menyediakan Jurusan ini:
                        </h6>

                        @if($hr->jurusan->sekolahs->isNotEmpty())
                            <ul class="list-group list-group-flush border-0">
                                @foreach($hr->jurusan->sekolahs as $sekolah)
                                    <li class="list-group-item px-0 py-2 border-bottom border-light bg-transparent d-flex align-items-start gap-2">
                                        <i class="bi bi-geo-alt-fill text-danger fs-6 mt-1 flex-shrink-0"></i>
                                        <div>
                                            <span class="fw-semibold text-dark d-block">{{ $sekolah->nama_sekolah }}</span>
                                            @if($sekolah->alamat)
                                                <small class="text-muted d-block">{{ $sekolah->alamat }}</small>
                                            @endif
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <div class="alert alert-light border rounded-3 p-3 text-center mb-0">
                                <i class="bi bi-exclamation-circle text-warning d-block fs-4 mb-1"></i>
                                <span class="text-muted small italic">Belum ada sekolah tersedia untuk jurusan ini.</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif

    <div class="mt-4 pt-2">
        <a href="{{ route('guru.rekomendasi', ['kelas' => $kelas]) }}" class="btn btn-outline-secondary rounded-3 px-4">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Hasil Rekomendasi
        </a>
    </div>
</div>
@endsection
