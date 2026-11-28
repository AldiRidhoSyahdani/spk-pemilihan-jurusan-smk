@extends('layouts.app')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

    .ahp-page-wrap {
        font-family: 'Inter', sans-serif;
    }

    /* ── Header Card ── */
    .ahp-header-card {
        background: linear-gradient(135deg, #1a1f36 0%, #2d3561 100%);
        border: none;
        border-radius: 18px;
        padding: 28px 32px;
        margin-bottom: 24px;
        color: #fff;
        box-shadow: 0 8px 32px rgba(45, 53, 97, 0.35);
    }
    .ahp-header-card h4 {
        font-size: 1.35rem;
        font-weight: 700;
        margin: 0 0 6px;
        letter-spacing: -0.3px;
    }
    .ahp-header-card p {
        margin: 0;
        opacity: .75;
        font-size: .9rem;
    }

    /* ── Legend Pills ── */
    .legend-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 26px;
    }
    .legend-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #fff;
        border: 1px solid #e5e9f0;
        border-radius: 50px;
        padding: 6px 14px;
        font-size: .82rem;
        font-weight: 500;
        color: #444;
        box-shadow: 0 1px 4px rgba(0,0,0,.06);
    }
    .legend-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    /* ── Comparison Row ── */
    .cmp-row {
        background: #fff;
        border: 1.5px solid #eaecf3;
        border-radius: 16px;
        padding: 22px 24px 18px;
        margin-bottom: 14px;
        transition: box-shadow .2s, border-color .2s;
    }
    .cmp-row:hover {
        box-shadow: 0 6px 24px rgba(45,53,97,.10);
        border-color: #c5cbdf;
    }

    .cmp-row-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
    }
    .cmp-seq {
        background: linear-gradient(135deg, #4f6ef7, #7c3aed);
        color: #fff;
        font-size: .78rem;
        font-weight: 700;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .cmp-titles {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: .88rem;
        font-weight: 600;
        color: #1a1f36;
    }
    .cmp-titles .vs-badge {
        background: #f1f3fb;
        color: #7c3aed;
        font-size: .72rem;
        font-weight: 700;
        padding: 2px 9px;
        border-radius: 50px;
        letter-spacing: .5px;
    }

    /* ── Scale Row ── */
    .scale-wrapper {
        display: flex;
        justify-content: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    /* Radio inputs hidden */
    .ahp-radio {
        position: absolute;
        opacity: 0;
        pointer-events: none;
        width: 0;
        height: 0;
    }

    /* Scale button */
    .scale-btn {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: 2px solid #d1d5e8;
        background: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: .85rem;
        font-weight: 700;
        color: #555;
        cursor: pointer;
        transition: all .18s cubic-bezier(.4,0,.2,1);
        user-select: none;
        line-height: 1;
    }
    .scale-btn:hover {
        border-color: #4f6ef7;
        color: #4f6ef7;
        transform: scale(1.08);
    }

    /* Checked state */
    .ahp-radio:checked + .scale-btn {
        background: linear-gradient(135deg, #4f6ef7, #2d3561);
        border-color: transparent;
        color: #fff;
        box-shadow: 0 4px 14px rgba(79,110,247,.4);
        transform: scale(1.13);
    }

    /* Button 1 (Equal) warna berbeda saat aktif */
    .ahp-radio.equal-radio:checked + .scale-btn {
        background: linear-gradient(135deg, #7c3aed, #6366f1);
        box-shadow: 0 4px 14px rgba(124,58,237,.4);
    }

    /* Scale hint label */
    .scale-hint {
        text-align: center;
        font-size: .75rem;
        color: #999;
        margin-top: 6px;
    }

    /* Submit button */
    .btn-submit-ahp {
        background: linear-gradient(135deg, #1a1f36 0%, #2d3561 60%, #4f6ef7 100%);
        color: #fff;
        border: none;
        border-radius: 50px;
        padding: 14px 48px;
        font-size: 1rem;
        font-weight: 700;
        letter-spacing: .3px;
        transition: all .2s;
        box-shadow: 0 6px 22px rgba(45,53,97,.3);
    }
    .btn-submit-ahp:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 30px rgba(79,110,247,.45);
        color: #fff;
    }
    .btn-submit-ahp:active { transform: translateY(0); }

    /* Responsive */
    @media (max-width: 768px) {
        .scale-btn { width: 34px; height: 34px; font-size: .78rem; }
        .cmp-row { padding: 16px 14px 14px; }
    }
    @media (max-width: 480px) {
        .scale-btn { width: 28px; height: 28px; font-size: .7rem; border-width: 1.5px; }
        .scale-wrapper { gap: 5px; }
    }
</style>

<div class="ahp-page-wrap">

    {{-- ── Header ── --}}
    <div class="ahp-header-card">
        <div class="d-flex align-items-center gap-3">
            <div style="font-size:2rem; line-height:1;">⚖️</div>
            <div>
                <h4>Perbandingan Berpasangan AHP</h4>
                <p>Pilih tingkat kepentingan antar kriteria menggunakan Skala Saaty (1 – 9)</p>
            </div>
        </div>
    </div>

    {{-- ── Legend ── --}}
    <div class="legend-bar">
        <div class="legend-pill"><span class="legend-dot" style="background:#4f6ef7"></span>Kiri lebih penting</div>
        <div class="legend-pill"><span class="legend-dot" style="background:#7c3aed"></span>1 = Sama penting</div>
        <div class="legend-pill"><span class="legend-dot" style="background:#059669"></span>Kanan lebih penting</div>
        <div class="legend-pill"><span class="legend-dot" style="background:#f59e0b"></span>3 = Sedikit lebih penting</div>
        <div class="legend-pill"><span class="legend-dot" style="background:#ef4444"></span>9 = Mutlak lebih penting</div>
    </div>

    {{-- ── Form ── --}}
    <form action="{{ route('admin.ahp.hitung') }}" method="POST" id="ahpForm">
        @csrf

        @php
            $scales = [1, 2, 3, 4, 5, 6, 7, 8, 9];
            $cmpIndex = 0;
        @endphp

        @foreach($kriteria as $i => $k1)
            @foreach($kriteria as $j => $k2)
                @if($i < $j)
                    @php
                        $cmpIndex++;
                        $key    = $k1->id_kriteria . '_' . $k2->id_kriteria;
                        $curVal = isset($comparisons[$k1->id_kriteria][$k2->id_kriteria])
                                  ? (float) $comparisons[$k1->id_kriteria][$k2->id_kriteria]
                                  : 1.0;

                        // Untuk tampilan 1-9, ambil nilai bulat >= 1
                        // Jika curVal < 1 (pernah disimpan sebagai pecahan), tampilkan 1
                        $activeBtn = ($curVal >= 1) ? (int) round($curVal) : 1;
                        if ($activeBtn < 1) $activeBtn = 1;
                        if ($activeBtn > 9) $activeBtn = 9;
                    @endphp

                    <div class="cmp-row" id="cmp-{{ $key }}">

                        {{-- Row header --}}
                        <div class="cmp-row-header">
                            <div class="cmp-seq">{{ $cmpIndex }}</div>
                            <div class="cmp-titles">
                                <span>{{ $k1->nama_kriteria }}</span>
                                <span class="vs-badge">VS</span>
                                <span>{{ $k2->nama_kriteria }}</span>
                            </div>
                        </div>

                        {{-- Scale UI: 1 2 3 4 5 6 7 8 9 --}}
                        <div class="scale-wrapper">
                            @foreach($scales as $s)
                                <input type="radio"
                                       class="ahp-radio {{ $s == 1 ? 'equal-radio' : '' }}"
                                       name="nilai[{{ $key }}]"
                                       id="S{{ $key }}_{{ $s }}"
                                       value="{{ $s }}"
                                       {{ $activeBtn === $s ? 'checked' : '' }}
                                       required>
                                <label class="scale-btn" for="S{{ $key }}_{{ $s }}">{{ $s }}</label>
                            @endforeach
                        </div>
                        <div class="scale-hint">1 = Sama penting &nbsp;|&nbsp; 9 = Mutlak lebih penting ({{ $k1->nama_kriteria }})</div>

                    </div>{{-- end .cmp-row --}}

                @endif
            @endforeach
        @endforeach

        {{-- ── Submit ── --}}
        <div class="text-center mt-5 mb-3">
            <button type="submit" class="btn-submit-ahp" id="btnSubmit">
                <i class="bi bi-calculator me-2"></i>Hitung &amp; Simpan Bobot
            </button>
        </div>

    </form>

</div>

{{-- Tidak perlu JavaScript tambahan: nilai radio langsung dikirim via name="nilai[key]" --}}

@endsection