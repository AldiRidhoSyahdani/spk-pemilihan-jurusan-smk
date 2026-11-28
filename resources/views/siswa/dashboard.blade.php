@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row mb-4">
        <div class="col-12 col-md-8">
            <div class="card bg-primary text-white border-0 shadow-sm rounded-4 p-3" style="background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%) !important;">
                <div class="card-body">
                    <h2 class="fw-bold mb-1">Selamat Datang, {{ session('nama') }}!</h2>
                    <p class="mb-0 opacity-90 small">Portal Sistem Rekomendasi Pemilihan Jurusan SMK (Studi Kasus: SMP Negeri 6 Kota Cirebon).</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 text-center p-3 h-100 d-flex justify-content-center">
                <div class="card-body">
                    <h6 class="text-uppercase text-muted small fw-bold mb-2">Kelas Anda</h6>
                    <span class="fs-2 fw-bold text-dark">{{ $siswa->kelas }}</span>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <!-- Questionnaire Status Card -->
        <div class="col-md-6 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-card-checklist text-primary me-2"></i>Status Pengisian Kuesioner</h5>
                </div>
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <p class="text-muted small">Untuk mendapatkan rekomendasi jurusan yang tepat, Anda wajib mengisi kuesioner minat dan faktor lingkungan.</p>
                        <div class="d-flex align-items-center mb-3">
                            <span class="fs-1 me-3">
                                @if($sudah_kuesioner)
                                    <i class="bi bi-check-circle-fill text-success"></i>
                                @else
                                    <i class="bi bi-exclamation-circle-fill text-warning"></i>
                                @endif
                            </span>
                            <div>
                                <h6 class="fw-bold mb-0">Kuesioner Minat & Lingkungan</h6>
                                <span class="small text-muted">{{ $sudah_kuesioner ? 'Sudah Diisi' : 'Belum Diisi' }}</span>
                            </div>
                        </div>
                    </div>
                    <div>
                        @if($sudah_kuesioner)
                            <a href="{{ route('siswa.kuesioner') }}" class="btn btn-outline-primary rounded-3 w-100">
                                <i class="bi bi-pencil-square me-1"></i> Edit Jawaban Kuesioner
                            </a>
                        @else
                            <a href="{{ route('siswa.kuesioner') }}" class="btn btn-primary rounded-3 w-100">
                                <i class="bi bi-arrow-right-circle me-1"></i> Mulai Isi Kuesioner
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Recommendation Status Card -->
        <div class="col-md-6 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-bookmark-star-fill text-primary me-2"></i>Rekomendasi Jurusan</h5>
                </div>
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <p class="text-muted small">Hasil rekomendasi akan dihitung berdasarkan gabungan bobot kriteria AHP dari Admin dan nilai SAW Anda.</p>
                        @if($hasil->isEmpty())
                            <div class="p-3 bg-light border rounded-3 mb-3 text-center">
                                <span class="text-muted small">Hasil rekomendasi belum diproses. Silakan hubungi Wali Kelas atau Admin setelah mengisi kuesioner.</span>
                            </div>
                        @else
                            <div class="p-3 bg-light border border-primary rounded-3 mb-3">
                                <h6 class="fw-bold mb-1 text-primary">Rekomendasi Utama:</h6>
                                <h4 class="fw-bold mb-0 text-dark">{{ $hasil->first()->jurusan->nama_jurusan }} ({{ $hasil->first()->jurusan->kode_jurusan }})</h4>
                                <span class="small text-muted d-block mt-1">Nilai Preferensi: {{ number_format($hasil->first()->nilai_preferensi, 4) }}</span>
                                <div class="mt-2 text-dark small">
                                    <i class="bi bi-building text-primary me-1"></i><strong>Tersedia di:</strong>
                                    @if($hasil->first()->jurusan->sekolahs->isNotEmpty())
                                        {{ $hasil->first()->jurusan->sekolahs->pluck('nama_sekolah')->join(', ') }}
                                    @else
                                        <span class="text-muted italic">Belum ditentukan</span>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                    <div>
                        @if(!$hasil->isEmpty())
                            <a href="{{ route('siswa.rekomendasi') }}" class="btn btn-primary rounded-3 w-100">
                                <i class="bi bi-eye me-1"></i> Lihat Detail Rekomendasi
                            </a>
                        @else
                            <button class="btn btn-secondary rounded-3 w-100" disabled>
                                <i class="bi bi-eye-slash me-1"></i> Rekomendasi Belum Tersedia
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
