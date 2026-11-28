@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
        <h4 class="mb-0 fw-bold text-dark"><i class="bi bi-award-fill text-primary me-2"></i>Bobot Kriteria Tersimpan</h4>
        <a href="{{ route('admin.ahp.index') }}" class="btn btn-primary btn-sm rounded-3">
            <i class="bi bi-calculator me-1"></i> Hitung Ulang AHP
        </a>
    </div>

    <div class="card-body">
        @if($bobots->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-exclamation-triangle fs-1 d-block mb-3 text-warning"></i>
                <h5>Belum ada bobot kriteria yang disimpan!</h5>
                <p class="small">Silakan jalankan perhitungan perbandingan berpasangan AHP terlebih dahulu untuk menghasilkan bobot.</p>
                <a href="{{ route('admin.ahp.index') }}" class="btn btn-primary rounded-3 mt-2">Mulai Perbandingan AHP</a>
            </div>
        @else
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="p-3 border border-success rounded-4 bg-light">
                        <h6 class="fw-bold mb-1 text-success"><i class="bi bi-shield-check me-1"></i> Status Validitas Bobot</h6>
                        <p class="small mb-0 text-muted">
                            Bobot kriteria saat ini dinilai <strong>VALID & KONSISTEN</strong> dengan Nilai Rasio Konsistensi (Consistency Ratio / CR): <strong class="text-dark">{{ number_format($cr, 4) }}</strong>.
                        </p>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle text-center">
                    <thead>
                        <tr class="table-dark">
                            <th width="80">No</th>
                            <th>Kode Kriteria</th>
                            <th>Nama Kriteria</th>
                            <th>Atribut</th>
                            <th>Bobot Prioritas</th>
                            <th>Persentase</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bobots as $b)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><span class="badge bg-secondary font-monospace">{{ $b->kriteria->kode_kriteria }}</span></td>
                            <td class="fw-semibold text-start ps-5">{{ $b->kriteria->nama_kriteria }}</td>
                            <td>
                                <span class="badge {{ $b->kriteria->atribut === 'benefit' ? 'bg-success' : 'bg-warning' }} text-uppercase">
                                    {{ $b->kriteria->atribut }}
                                </span>
                            </td>
                            <td class="fw-bold text-primary fs-5">{{ number_format($b->bobot, 4) }}</td>
                            <td class="fw-semibold">{{ number_format($b->bobot * 100, 2) }}%</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
