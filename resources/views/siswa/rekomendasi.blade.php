@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    @if($hasil->isEmpty())
        <div class="card shadow-sm border-0 text-center py-5">
            <div class="card-body">
                <i class="bi bi-bookmark-x fs-1 text-muted d-block mb-3"></i>
                <h4 class="fw-bold text-muted">Rekomendasi Belum Tersedia</h4>
                <p class="text-muted small">Hasil rekomendasi jurusan Anda belum diproses. Pastikan Anda sudah mengisi kuesioner dan Admin/Guru sudah menginput nilai serta menjalankan perhitungan SAW.</p>
                <a href="{{ route('siswa.kuesioner') }}" class="btn btn-primary rounded-3 mt-2">
                    <i class="bi bi-card-checklist me-1"></i> Isi Kuesioner Sekarang
                </a>
            </div>
        </div>
    @else
        {{-- Top Recommendation Banner --}}
        <div class="card border-0 shadow-sm mb-4 rounded-4 text-white" style="background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);">
            <div class="card-body p-4">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <span class="badge bg-white text-primary fw-bold mb-2">🏆 REKOMENDASI TERBAIK</span>
                        <h2 class="fw-bold mb-1">{{ $hasil->first()->jurusan->nama_jurusan }}</h2>
                        <p class="opacity-90 mb-2">Kode Jurusan: <strong>{{ $hasil->first()->jurusan->kode_jurusan }}</strong></p>
                        <p class="opacity-80 small mb-2">{{ $hasil->first()->jurusan->deskripsi }}</p>
                        <div class="small bg-white bg-opacity-20 p-2 rounded-3">
                            <i class="bi bi-building me-1"></i><strong>Tersedia di:</strong>
                            @if($hasil->first()->jurusan->sekolahs->isNotEmpty())
                                {{ $hasil->first()->jurusan->sekolahs->pluck('nama_sekolah')->join(', ') }}
                            @else
                                <span class="opacity-75 italic">Belum ditentukan</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                        <div class="d-inline-block text-center p-3 rounded-4" style="background: rgba(255,255,255,0.15);">
                            <span class="d-block fs-1 fw-bold">{{ number_format($hasil->first()->nilai_preferensi, 4) }}</span>
                            <span class="small opacity-90">Nilai Preferensi SAW</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- All Rankings --}}
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-list-ol text-primary me-2"></i>Ranking Rekomendasi Jurusan - {{ $siswa->nama }}</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th class="text-center" width="80">Ranking</th>
                                <th>Jurusan</th>
                                <th class="text-center">Nilai Preferensi (SAW)</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($hasil as $item)
                            <tr class="{{ $loop->first ? 'table-warning' : '' }}">
                                <td class="text-center">
                                    @if($loop->first)
                                        <span class="badge bg-warning text-dark fs-6 px-3 py-2"><i class="bi bi-trophy-fill me-1"></i>#1</span>
                                    @else
                                        <span class="fw-bold text-muted fs-5">#{{ $item->ranking }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div>
                                        <span class="fw-bold d-block">{{ $item->jurusan->nama_jurusan }}</span>
                                        <span class="badge bg-secondary small font-monospace mb-1">{{ $item->jurusan->kode_jurusan }}</span>
                                        <div class="small text-muted">
                                            <i class="bi bi-building me-1"></i>Tersedia di:
                                            @if($item->jurusan->sekolahs->isNotEmpty())
                                                {{ $item->jurusan->sekolahs->pluck('nama_sekolah')->join(', ') }}
                                            @else
                                                <span class="italic text-muted">Belum ditentukan</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="fw-bold {{ $loop->first ? 'text-primary fs-5' : '' }}">
                                        {{ number_format($item->nilai_preferensi, 4) }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    @if($loop->first)
                                        <span class="badge bg-success px-3 py-2">✓ Sangat Direkomendasikan</span>
                                    @elseif($loop->index == 1)
                                        <span class="badge bg-info px-3 py-2">Alternatif Baik</span>
                                    @else
                                        <span class="badge bg-light text-muted px-3 py-2">Alternatif</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="mt-3">
            <a href="{{ route('siswa.dashboard') }}" class="btn btn-secondary rounded-3 px-4">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
            </a>
        </div>
    @endif
</div>
@endsection
