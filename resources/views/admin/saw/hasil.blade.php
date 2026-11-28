@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row mb-4 g-3">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 text-center p-3 h-100" style="background:linear-gradient(135deg,#4f46e5,#3b82f6);">
                <div class="card-body text-white py-3">
                    <i class="bi bi-people-fill fs-1 mb-2 d-block opacity-75"></i>
                    <h2 class="fw-bold mb-0">{{ $total_siswa }}</h2>
                    <span class="small opacity-90">Total Siswa</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 text-center p-3 h-100" style="background:linear-gradient(135deg,#059669,#10b981);">
                <div class="card-body text-white py-3">
                    <i class="bi bi-check-circle-fill fs-1 mb-2 d-block opacity-75"></i>
                    <h2 class="fw-bold mb-0">{{ $sudah_proses }}</h2>
                    <span class="small opacity-90">Sudah Diproses SAW</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 text-center p-3 h-100" style="background:linear-gradient(135deg,#d97706,#f59e0b);">
                <div class="card-body text-white py-3">
                    <i class="bi bi-clock-history fs-1 mb-2 d-block opacity-75"></i>
                    <h2 class="fw-bold mb-0">{{ $total_siswa - $sudah_proses }}</h2>
                    <span class="small opacity-90">Belum Diproses</span>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h4 class="mb-0 fw-bold"><i class="bi bi-file-earmark-bar-graph text-primary me-2"></i>Hasil Rekomendasi Jurusan — Semua Siswa</h4>
            <div class="d-flex gap-2">
                <form action="{{ route('admin.saw.hitung') }}" method="POST" id="form-hitung-saw">
                    @csrf
                    <button type="button" class="btn btn-success rounded-3 btn-sm fw-semibold"
                        data-confirm="Seluruh hasil rekomendasi akan dihitung ulang menggunakan data penilaian terbaru."
                        data-title="Hitung Ulang SAW?"
                        data-icon="question"
                        data-form-id="form-hitung-saw"
                        data-confirm-text="<i class='bi bi-arrow-clockwise me-1'></i> Ya, Hitung Ulang">
                        <i class="bi bi-arrow-clockwise me-1"></i> Hitung Ulang SAW
                    </button>
                </form>
                <a href="{{ route('admin.saw.cetak', ['kelas' => request('kelas')]) }}" target="_blank" class="btn btn-outline-secondary rounded-3 btn-sm">
                    <i class="bi bi-printer me-1"></i> Cetak Laporan
                </a>
            </div>
        </div>

        <div class="px-3 pt-3">
    <form method="GET" action="{{ route('admin.saw.hasil') }}" class="row">
        <div class="col-md-3">
            <select name="kelas" class="form-select">
                <option value="">Semua Kelas</option>

                @foreach(['9A','9B','9C','9D','9E','9F','9G','9H','9I','9J','9K'] as $k)
                    <option value="{{ $k }}"
                        {{ request('kelas') == $k ? 'selected' : '' }}>
                        Kelas {{ $k }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-funnel"></i> Filter
            </button>
        </div>

        <div class="col-md-2">
            <a href="{{ route('admin.saw.hasil') }}" class="btn btn-secondary">
                Reset
            </a>
        </div>
    </form>
</div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" style="table-layout: fixed; width: 100%;">
                    <colgroup>
                        <col style="width: 60px;">
                        <col style="width: auto;">
                        <col style="width: 80px;">
                        <col style="width: 220px;">
                        <col style="width: auto;">
                        <col style="width: 140px;">
                    </colgroup>
                    <thead class="table-dark">
                        <tr>
                            <th class="text-center align-middle py-3" style="font-weight:600;">No</th>
                            <th class="text-start align-middle py-3" style="font-weight:600;">Nama Siswa</th>
                            <th class="text-center align-middle py-3" style="font-weight:600;">Kelas</th>
                            <th class="text-center align-middle py-3" style="font-weight:600;">Jurusan Rekomendasi</th>
                            <th class="text-start align-middle py-3" style="font-weight:600;">Sekolah</th>
                            <th class="text-center align-middle py-3" style="font-weight:600;">Nilai Preferensi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($siswa as $s)
                        <tr>
                            <td class="text-center align-middle py-3">{{ $loop->iteration }}</td>
                            <td class="text-start align-middle py-3 fw-semibold">{{ $s->nama }}</td>
                            <td class="text-center align-middle py-3">{{ $s->kelas }}</td>
                            @if($s->hasilRekomendasi->isNotEmpty())
                                <td class="text-start align-middle py-3">
                                    @foreach($s->hasilRekomendasi as $hr)
                                    <div class="{{ !$loop->last ? 'mb-2 pb-2 border-bottom border-light' : '' }}">
                                        <div class="d-flex align-items-center gap-1">
                                            @if($hr->ranking == 1)
                                                <span class="badge bg-success px-2 py-1"><i class="bi bi-trophy-fill me-1"></i>Pilihan 1: {{ $hr->jurusan->kode_jurusan }}</span>
                                            @elseif($hr->ranking == 2)
                                                <span class="badge bg-primary px-2 py-1"><i class="bi bi-award-fill me-1"></i>Pilihan 2: {{ $hr->jurusan->kode_jurusan }}</span>
                                            @elseif($hr->ranking == 3)
                                                <span class="badge bg-info text-dark px-2 py-1"><i class="bi bi-star-fill me-1"></i>Pilihan 3: {{ $hr->jurusan->kode_jurusan }}</span>
                                            @else
                                                <span class="badge bg-secondary px-2 py-1">Pilihan {{ $hr->ranking }}: {{ $hr->jurusan->kode_jurusan }}</span>
                                            @endif
                                        </div>
                                        <span class="d-block small text-dark fw-semibold mt-1 ms-1">{{ $hr->jurusan->nama_jurusan }}</span>
                                    </div>
                                    @endforeach
                                </td>
                                <td class="text-center align-middle py-3">
                                    <a href="{{ route('admin.saw.sekolah', ['id_siswa' => $s->id_siswa, 'kelas' => request('kelas')]) }}" class="btn btn-outline-primary btn-sm rounded-3 fw-semibold shadow-sm">
                                        <i class="bi bi-building me-1"></i> Lihat Sekolah
                                    </a>
                                </td>
                                <td class="text-center align-middle py-3">
                                    @foreach($s->hasilRekomendasi as $hr)
                                    <div class="{{ !$loop->last ? 'mb-2 pb-2 border-bottom border-light' : '' }} fw-bold text-primary fs-6 py-1">
                                        @if($hr->ranking == 1) 🥇 @elseif($hr->ranking == 2) 🥈 @elseif($hr->ranking == 3) 🥉 @endif
                                        {{ number_format($hr->nilai_preferensi, 4) }}
                                    </div>
                                    @endforeach
                                </td>
                            @else
                                <td class="text-center align-middle py-3" colspan="3">
                                    <span class="badge bg-warning text-dark">Belum Diproses</span>
                                </td>
                            @endif
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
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
</div>
@endsection
