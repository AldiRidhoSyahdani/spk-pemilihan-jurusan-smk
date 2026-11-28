@extends('layouts.app')

@section('content')
<style>
    .step-badge {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: linear-gradient(135deg, #4f46e5, #7c3aed);
        color: #fff;
        font-weight: 700;
        font-size: 1rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 2px 8px rgba(79,70,229,.35);
    }
    .step-title {
        font-size: 1.05rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0;
    }
    .step-sub {
        font-size: .8rem;
        color: #64748b;
        margin-bottom: 0;
    }
    .step-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,.07);
        margin-bottom: 1.5rem;
        overflow: hidden;
    }
    .step-card .card-header {
        background: linear-gradient(90deg, #f8faff 0%, #eef2ff 100%);
        border-bottom: 1px solid #e0e7ff;
        padding: 0.85rem 1.25rem;
    }
    .table-proses thead th {
        background: #1e293b;
        color: #fff;
        font-size: .78rem;
        letter-spacing: .04em;
        white-space: nowrap;
        padding: 0.6rem 0.75rem;
        font-weight: 600;
    }
    .table-proses td {
        font-size: .82rem;
        padding: 0.5rem 0.75rem;
        vertical-align: middle;
        white-space: nowrap;
    }
    .table-proses tbody tr:hover {
        background-color: #f0f4ff;
    }
    .pill-kode {
        display: inline-block;
        padding: 2px 10px;
        border-radius: 20px;
        font-size: .75rem;
        font-weight: 700;
        background: #e0e7ff;
        color: #4338ca;
    }
    .badge-rank-1 { background: linear-gradient(135deg,#f59e0b,#d97706); color:#fff; }
    .accordion-item { border: none; margin-bottom: .5rem; }
    .accordion-button { font-weight: 600; border-radius: 8px !important; background: #f8faff; color: #1e293b; }
    .accordion-button:not(.collapsed) { background: #eef2ff; color: #4f46e5; box-shadow: none; }
    .accordion-body { background: #fafbff; }
    .formula-box {
        background: #1e293b;
        border-radius: 8px;
        padding: 0.75rem 1rem;
        font-family: 'Courier New', monospace;
        font-size: .82rem;
        color: #94a3b8;
    }
    .formula-box .hl { color: #7dd3fc; }
    .formula-box .hl2 { color: #86efac; }
    .breadcrumb-arrow { color: #94a3b8; margin: 0 .35rem; font-size: .85rem; }
</style>

{{-- ═══════════════════════════════ HEADER ═══════════════════════════════ --}}
<div class="d-flex align-items-center gap-2 mb-1 small text-muted">
    <a href="{{ route('admin.nilai.index') }}" class="text-decoration-none text-muted">Penilaian Siswa</a>
    <span class="breadcrumb-arrow">›</span>
    <span class="fw-semibold text-primary">Proses Perhitungan SAW</span>
    <span class="breadcrumb-arrow">›</span>
    <span>Hasil Rekomendasi</span>
</div>

<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-3">
    <div>
        <h3 class="fw-bold mb-1" style="color:#1e293b;">
            <i class="bi bi-cpu-fill text-primary me-2"></i>Proses Perhitungan SAW
        </h3>
        <p class="text-muted small mb-0">
            Dokumentasi lengkap setiap langkah metode <strong>Simple Additive Weighting (SAW)</strong>
            yang dikombinasikan dengan bobot <strong>AHP</strong>.
            Terdapat <strong>{{ count($prosesData) }}</strong> siswa yang akan diproses.
        </p>
    </div>

    {{-- Tombol Simpan --}}
    <form action="{{ route('admin.saw.simpan') }}" method="POST" id="form-simpan-saw-top">
        @csrf
        <button type="button" id="btn-simpan-saw" class="btn btn-success fw-semibold px-4 rounded-3 shadow-sm"
            data-confirm="Hasil rekomendasi akan disimpan ke database. Data rekomendasi lama akan ditimpa."
            data-title="Simpan Hasil Rekomendasi?"
            data-icon="question"
            data-form-id="form-simpan-saw-top"
            data-confirm-text="<i class='bi bi-save2-fill me-1'></i> Ya, Simpan">
            <i class="bi bi-save2-fill me-1"></i> Simpan Hasil Rekomendasi
        </button>
    </form>
</div>

{{-- ═══════════════════ LANGKAH 1: BOBOT KRITERIA AHP ═══════════════════ --}}
<div class="step-card card">
    <div class="card-header d-flex align-items-center gap-3">
        <span class="step-badge">1</span>
        <div>
            <p class="step-title">Bobot Kriteria Hasil AHP</p>
            <p class="step-sub">Bobot prioritas yang diperoleh dari perhitungan Analytic Hierarchy Process (AHP).</p>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-proses mb-0">
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th>Kode</th>
                        <th>Nama Kriteria</th>
                        <th class="text-center">Atribut</th>
                        <th class="text-center">Bobot (w<sub>j</sub>)</th>
                        <th class="text-center">Persentase</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bobots as $b)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td><span class="pill-kode">{{ $b->kriteria->kode_kriteria }}</span></td>
                        <td class="fw-semibold">{{ $b->kriteria->nama_kriteria }}</td>
                        <td class="text-center">
                            <span class="badge {{ $b->kriteria->atribut === 'benefit' ? 'bg-success' : 'bg-warning text-dark' }}">
                                {{ strtoupper($b->kriteria->atribut) }}
                            </span>
                        </td>
                        <td class="text-center fw-bold text-primary">{{ number_format($b->bobot, 4) }}</td>
                        <td class="text-center">{{ number_format($b->bobot * 100, 2) }}%</td>
                    </tr>
                    @endforeach
                    <tr class="table-light fw-bold">
                        <td colspan="4" class="text-end text-muted small">Total Bobot</td>
                        <td class="text-center text-success">{{ number_format(array_sum($weights), 4) }}</td>
                        <td class="text-center text-success">100%</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- ═══════════════════ LANGKAH 2–5: DETAIL PER SISWA ═══════════════════ --}}
@if(empty($prosesData))
    <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle me-2"></i>
        Belum ada siswa yang memiliki data penilaian lengkap.
    </div>
@else

{{-- Navigasi tab ringkasan siswa --}}
<div class="step-card card">
    <div class="card-header d-flex align-items-center gap-3">
        <span class="step-badge" style="background:linear-gradient(135deg,#0ea5e9,#2563eb);">★</span>
        <div>
            <p class="step-title">Ringkasan Hasil Ranking per Siswa</p>
            <p class="step-sub">Klik nama siswa di bawah untuk melihat detail perhitungan.</p>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-proses table-hover mb-0">
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th>Nama Siswa</th>
                        <th class="text-center">Kelas</th>
                        <th class="text-center">Jurusan Terbaik</th>
                        <th class="text-center">Nilai Vi</th>
                        <th class="text-center">Lihat Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($prosesData as $idx => $d)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td class="fw-semibold">{{ $d['siswa']->nama }}</td>
                        <td class="text-center">{{ $d['siswa']->kelas }}</td>
                        <td class="text-center">
                            <span class="badge px-3 py-2" style="background:linear-gradient(135deg,#059669,#10b981);">
                                <i class="bi bi-trophy-fill me-1"></i>{{ $d['best']['kode'] }}
                            </span>
                        </td>
                        <td class="text-center fw-bold text-primary">{{ number_format($d['best']['Vi'], 4) }}</td>
                        <td class="text-center">
                            <a href="#akordion-siswa-{{ $idx }}" class="btn btn-outline-primary btn-sm rounded-3"
                               onclick="toggleAndScroll('akordion-siswa-{{ $idx }}')">
                                <i class="bi bi-eye me-1"></i>Detail
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- ═══════════════════ DETAIL PER-SISWA (ACCORDION) ═══════════════════ --}}
<div class="accordion" id="accordionSiswa">
@foreach($prosesData as $idx => $d)
@php
    $siswa     = $d['siswa'];
    $raw       = $d['rawScores'];
    $matrix    = $d['matrix'];
    $colMaxes  = $d['colMaxes'];
    $normalized= $d['normalized'];
    $results   = $d['results'];
    $best      = $d['best'];
@endphp
<div class="accordion-item step-card" id="akordion-siswa-{{ $idx }}">
    <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#collapse-{{ $idx }}"
                aria-expanded="false">
            <span class="me-3">
                <span class="badge rounded-pill px-3 py-2" style="background:linear-gradient(135deg,#4f46e5,#7c3aed);">
                    Siswa #{{ $idx + 1 }}
                </span>
            </span>
            <span class="fw-bold">{{ $siswa->nama }}</span>
            <span class="ms-2 text-muted small fw-normal">— Kelas {{ $siswa->kelas }}</span>
            <span class="ms-auto me-3 badge badge-rank-1 rounded-pill px-3">
                <i class="bi bi-trophy-fill me-1"></i>{{ $best['kode'] }} | Vi = {{ number_format($best['Vi'], 4) }}
            </span>
        </button>
    </h2>
    <div id="collapse-{{ $idx }}" class="accordion-collapse collapse">
        <div class="accordion-body px-0 py-0">

            {{-- ─── Sub-step A: Matriks Keputusan ─── --}}
            <div class="p-3 border-bottom">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="step-badge" style="width:28px;height:28px;font-size:.8rem;background:linear-gradient(135deg,#0ea5e9,#2563eb);">2</span>
                    <div>
                        <span class="fw-bold small">Matriks Keputusan</span>
                        <span class="text-muted small ms-2">
                            (Nilai mentah siswa → Rating fuzzy per jurusan)
                        </span>
                    </div>
                </div>
                <div class="formula-box mb-3 small">
                    <span class="hl">Nilai Mentah Siswa:</span>
                    C1={{ $raw['C1'] }}, C2={{ $raw['C2'] }}, C3={{ $raw['C3'] }},
                    C4={{ $raw['C4'] }}, C5={{ $raw['C5'] }} (×20 = {{ $raw['C5']*20 }}), C6={{ $raw['C6'] }}
                </div>
                <div class="table-responsive">
                    <table class="table table-proses table-bordered mb-0">
                        <thead>
                            <tr>
                                <th>Jurusan</th>
                                @foreach($crits as $c)<th class="text-center">{{ $c }}</th>@endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($matrix as $jId => $row)
                            <tr @if(isset($results[$jId]) && $results[$jId]['ranking'] === 1) style="background:#f0fdf4;" @endif>
                                <td>
                                    <span class="pill-kode">{{ $row['kode'] }}</span>
                                    <span class="ms-1 small text-muted">{{ $row['nama'] }}</span>
                                </td>
                                @foreach($crits as $c)
                                <td class="text-center">{{ number_format($row[$c], 2) }}</td>
                                @endforeach
                            </tr>
                            @endforeach
                            <tr class="table-warning fw-bold">
                                <td class="text-end small">Max (x<sub>j</sub>)</td>
                                @foreach($crits as $c)
                                <td class="text-center text-danger">{{ number_format($colMaxes[$c], 2) }}</td>
                                @endforeach
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- ─── Sub-step B: Normalisasi ─── --}}
            <div class="p-3 border-bottom">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="step-badge" style="width:28px;height:28px;font-size:.8rem;background:linear-gradient(135deg,#d97706,#f59e0b);">3</span>
                    <div>
                        <span class="fw-bold small">Matriks Normalisasi SAW</span>
                        <span class="text-muted small ms-2">
                            r<sub>ij</sub> = x<sub>ij</sub> / max(x<sub>j</sub>)
                        </span>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-proses table-bordered mb-0">
                        <thead>
                            <tr>
                                <th>Jurusan</th>
                                @foreach($crits as $c)<th class="text-center">r<sub>{{ strtolower($c) }}</sub></th>@endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($normalized as $jId => $nr)
                            <tr @if(isset($results[$jId]) && $results[$jId]['ranking'] === 1) style="background:#f0fdf4;" @endif>
                                <td>
                                    <span class="pill-kode">{{ $nr['kode'] }}</span>
                                    <span class="ms-1 small text-muted">{{ $nr['nama'] }}</span>
                                </td>
                                @foreach($crits as $c)
                                <td class="text-center">{{ number_format($nr[$c], 4) }}</td>
                                @endforeach
                            </tr>
                            @endforeach
                            <tr class="table-light fw-semibold small">
                                <td class="text-end text-muted">Bobot (w<sub>j</sub>)</td>
                                @foreach($crits as $c)
                                <td class="text-center text-primary">{{ number_format($weights[$c], 4) }}</td>
                                @endforeach
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- ─── Sub-step C: Nilai Preferensi ─── --}}
            <div class="p-3 border-bottom">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="step-badge" style="width:28px;height:28px;font-size:.8rem;background:linear-gradient(135deg,#7c3aed,#a855f7);">4</span>
                    <div>
                        <span class="fw-bold small">Nilai Preferensi (V<sub>i</sub>)</span>
                        <span class="text-muted small ms-2">
                            V<sub>i</sub> = Σ (w<sub>j</sub> × r<sub>ij</sub>)
                        </span>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-proses table-bordered mb-0">
                        <thead>
                            <tr>
                                <th>Jurusan</th>
                                @foreach($crits as $c)<th class="text-center">w<sub>{{ strtolower($c) }}</sub>×r<sub>{{ strtolower($c) }}</sub></th>@endforeach
                                <th class="text-center">V<sub>i</sub></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($results as $jId => $res)
                            <tr @if($res['ranking'] === 1) style="background:#f0fdf4;" @endif>
                                <td>
                                    <span class="pill-kode">{{ $res['kode'] }}</span>
                                    <span class="ms-1 small text-muted">{{ $res['nama'] }}</span>
                                </td>
                                @foreach($crits as $c)
                                <td class="text-center small">{{ number_format($res['detail'][$c], 4) }}</td>
                                @endforeach
                                <td class="text-center fw-bold text-primary">{{ number_format($res['Vi'], 4) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- ─── Sub-step D: Ranking ─── --}}
            <div class="p-3">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="step-badge" style="width:28px;height:28px;font-size:.8rem;background:linear-gradient(135deg,#059669,#10b981);">5</span>
                    <div>
                        <span class="fw-bold small">Hasil Ranking Jurusan</span>
                        <span class="text-muted small ms-2">
                            Diurutkan dari nilai V<sub>i</sub> terbesar ke terkecil.
                        </span>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-proses table-bordered mb-0">
                        <thead>
                            <tr>
                                <th class="text-center">Ranking</th>
                                <th>Jurusan</th>
                                <th class="text-center">Nilai V<sub>i</sub></th>
                                <th class="text-center">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($results as $res)
                            <tr @if($res['ranking'] === 1) style="background:#f0fdf4;font-weight:600;" @endif>
                                <td class="text-center">
                                    @if($res['ranking'] === 1)
                                        <span class="badge rounded-pill badge-rank-1 px-3">
                                            <i class="bi bi-trophy-fill me-1"></i>#1
                                        </span>
                                    @else
                                        <span class="badge bg-light text-dark border">#{{ $res['ranking'] }}</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="pill-kode">{{ $res['kode'] }}</span>
                                    <span class="ms-1">{{ $res['nama'] }}</span>
                                </td>
                                <td class="text-center {{ $res['ranking'] === 1 ? 'text-success fw-bold' : '' }}">
                                    {{ number_format($res['Vi'], 6) }}
                                </td>
                                <td class="text-center">
                                    @if($res['ranking'] === 1)
                                        <span class="badge bg-success">
                                            <i class="bi bi-check-circle me-1"></i>Rekomendasi Terbaik
                                        </span>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>{{-- end accordion-body --}}
    </div>
</div>{{-- end accordion-item --}}
@endforeach
</div>{{-- end accordion --}}

@endif

{{-- ═══════════════════ TOMBOL BAWAH ═══════════════════ --}}
<div class="d-flex justify-content-between align-items-center mt-4 flex-wrap gap-2">
    <a href="{{ route('admin.nilai.index') }}" class="btn btn-outline-secondary rounded-3">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Penilaian
    </a>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('admin.saw.hasil') }}" class="btn btn-outline-primary rounded-3">
            <i class="bi bi-bar-chart-fill me-1"></i> Lihat Hasil Rekomendasi
        </a>
        <form action="{{ route('admin.saw.simpan') }}" method="POST" id="form-simpan-saw-bottom">
            @csrf
            <button type="button" class="btn btn-success fw-semibold rounded-3 px-4 shadow-sm"
                data-confirm="Hasil rekomendasi akan disimpan ke database. Data rekomendasi lama akan ditimpa."
                data-title="Simpan Hasil Rekomendasi?"
                data-icon="question"
                data-form-id="form-simpan-saw-bottom"
                data-confirm-text="<i class='bi bi-save2-fill me-1'></i> Ya, Simpan">
                <i class="bi bi-save2-fill me-1"></i> Simpan Hasil Rekomendasi
            </button>
        </form>
    </div>
</div>

@endsection

<script>
function toggleAndScroll(id) {
    const el = document.getElementById(id);
    if (!el) return;
    const btn = el.querySelector('.accordion-button');
    if (btn && btn.classList.contains('collapsed')) {
        btn.click();
    }
    setTimeout(() => {
        el.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }, 320);
}
</script>
