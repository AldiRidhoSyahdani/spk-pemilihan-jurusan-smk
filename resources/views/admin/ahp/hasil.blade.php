@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row">
        <div class="col-12">
            <!-- Consistency Status Card -->
            <div class="card mb-4 border-0 shadow-sm">
                <div class="card-body p-4 d-flex align-items-center justify-content-between rounded-4" style="background: {{ $isConsistent ? 'linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%)' : 'linear-gradient(135deg, #fee2e2 0%, #fecaca 100%)' }};">
                    <div>
                        <span class="badge {{ $isConsistent ? 'bg-success' : 'bg-danger' }} text-uppercase px-3 py-2 fs-7 mb-2">
                            {{ $isConsistent ? 'Konsisten' : 'Tidak Konsisten' }}
                        </span>
                        <h3 class="fw-bold mb-1 text-dark">Hasil Perhitungan AHP</h3>
                        <p class="mb-0 text-muted small">
                            Rasio Konsistensi (Consistency Ratio / CR) bernilai: <strong class="text-dark">{{ number_format($cr, 4) }}</strong>.
                            @if($isConsistent)
                                Matriks perbandingan dinilai KONSISTEN karena nilai CR < 0.10. Bobot kriteria telah disimpan!
                            @else
                                Matriks perbandingan dinilai TIDAK KONSISTEN karena nilai CR &ge; 0.10. Mohon ulangi perbandingan berpasangan.
                            @endif
                        </p>
                    </div>
                    <div class="fs-1 text-dark opacity-50 pe-3">
                        <i class="bi {{ $isConsistent ? 'bi-check-circle-fill text-success' : 'bi-exclamation-triangle-fill text-danger' }}"></i>
                    </div>
                </div>
            </div>

            <!-- Weight Results Cards -->
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-award-fill text-primary me-2"></i>Bobot Kriteria Hasil Perhitungan AHP</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($kriteria as $idx => $k)
                        <div class="col-md-4 mb-3">
                            <div class="p-3 border rounded-3 bg-light">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <span class="badge bg-secondary font-monospace mb-1">{{ $k->kode_kriteria }}</span>
                                        <h6 class="fw-bold mb-0">{{ $k->nama_kriteria }}</h6>
                                    </div>
                                    <div class="text-end">
                                        <span class="fs-4 fw-bold text-primary">{{ number_format($weights[$idx], 4) }}</span>
                                        <span class="d-block text-muted small">{{ number_format($weights[$idx]*100, 1) }}%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Original Matrix Card -->
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-grid-3x3-gap text-primary me-2"></i>Matriks Perbandingan Berpasangan</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped text-center align-middle">
                            <thead>
                                <tr class="table-dark">
                                    <th>Kriteria</th>
                                    @foreach($kriteria as $k)
                                        <th>{{ $k->kode_kriteria }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($kriteria as $i => $k1)
                                    <tr>
                                        <td class="fw-bold table-light">{{ $k1->kode_kriteria }} ({{ $k1->nama_kriteria }})</td>
                                        @foreach($kriteria as $j => $k2)
                                            <td>{{ number_format($matrix[$i][$j], 4) }}</td>
                                        @endforeach
                                    </tr>
                                @endforeach
                                <tr class="table-info fw-bold">
                                    <td>Jumlah Kolom</td>
                                    @foreach($colSums as $sum)
                                        <td>{{ number_format($sum, 4) }}</td>
                                    @endforeach
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Normalized Matrix & Weights Card -->
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-check2-all text-primary me-2"></i>Matriks Normalisasi & Prioritas (Eigen Vector)</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped text-center align-middle">
                            <thead>
                                <tr class="table-dark">
                                    <th>Kriteria</th>
                                    @foreach($kriteria as $k)
                                        <th>{{ $k->kode_kriteria }}</th>
                                    @endforeach
                                    <th class="table-success text-dark">Eigen Vector (Bobot)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($kriteria as $i => $k1)
                                    <tr>
                                        <td class="fw-bold table-light">{{ $k1->kode_kriteria }}</td>
                                        @foreach($kriteria as $j => $k2)
                                            <td>{{ number_format($normMatrix[$i][$j], 4) }}</td>
                                        @endforeach
                                        <td class="fw-bold table-success text-primary">{{ number_format($weights[$i], 4) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Consistency Analysis Table -->
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-activity text-primary me-2"></i>Detail Analisis Konsistensi</h5>
                </div>
                <div class="card-body p-0">
                    <table class="table table-bordered mb-0">
                        <tbody>
                            <tr>
                                <th class="table-light py-3 ps-4" width="350">Maksimum Eigenvalue (&lambda; max)</th>
                                <td class="py-3 ps-4 fw-semibold">{{ number_format($lambdaMax, 4) }}</td>
                            </tr>
                            <tr>
                                <th class="table-light py-3 ps-4">Consistency Index (CI)</th>
                                <td class="py-3 ps-4 fw-semibold">{{ number_format($ci, 4) }}</td>
                            </tr>
                            <tr>
                                <th class="table-light py-3 ps-4">Random Index (RI) untuk n = {{ count($kriteria) }}</th>
                                <td class="py-3 ps-4 fw-semibold">{{ number_format($riValue, 4) }}</td>
                            </tr>
                            <tr>
                                <th class="table-light py-3 ps-4">Consistency Ratio (CR) = CI / RI</th>
                                <td class="py-3 ps-4 fw-bold {{ $isConsistent ? 'text-success' : 'text-danger' }} fs-5">
                                    {{ number_format($cr, 4) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="my-4">
                <a href="{{ route('admin.ahp.index') }}" class="btn btn-secondary rounded-3 px-4 py-2">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Form Perbandingan
                </a>
                @if($isConsistent)
                    <a href="{{ route('admin.ahp.bobot') }}" class="btn btn-primary rounded-3 px-4 py-2 ms-2">
                        Lihat Bobot Tersimpan <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                @endif
            </div>

        </div>
    </div>
</div>
@endsection
