<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Hasil Rekomendasi Pemilihan Jurusan SMK — SMP Negeri 6 Kota Cirebon</title>
    <style>
        /* General styling for screen preview */
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11pt;
            color: #000;
            line-height: 1.4;
            background-color: #f4f6f9;
            margin: 0;
            padding: 20px;
        }
        .container-print {
            max-width: 900px;
            margin: 0 auto;
            background-color: #fff;
            padding: 40px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        
        /* Kop Laporan (Header) */
        .kop-laporan {
            display: flex;
            align-items: center;
            justify-content: center;
            padding-bottom: 10px;
            position: relative;
        }
        .kop-logo {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            width: 75px;
            height: auto;
        }
        .kop-logo img {
            width: 100%;
            height: auto;
        }
        .kop-text {
            text-align: center;
            width: 100%;
            padding: 0 85px;
        }
        .kop-text h4 {
            margin: 0;
            font-size: 11pt;
            font-weight: normal;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .kop-text h3 {
            margin: 3px 0;
            font-size: 14pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .kop-text p {
            margin: 2px 0;
            font-size: 9.5pt;
        }
        
        /* Garis Kop Surat Ganda (Thick & Thin) */
        .kop-line {
            border-top: 2.5px solid #000;
            border-bottom: 0.5px solid #000;
            height: 3px;
            margin-top: 5px;
            margin-bottom: 25px;
        }

        /* Judul Laporan */
        .report-title-container {
            text-align: center;
            margin-bottom: 25px;
        }
        .report-title {
            font-size: 13pt;
            font-weight: bold;
            text-transform: uppercase;
            margin: 0 0 15px 0;
            text-decoration: underline;
        }
        
        /* Meta Info Table */
        .meta-table {
            margin: 0 auto;
            border-collapse: collapse;
            font-size: 11pt;
        }
        .meta-table td {
            padding: 3px 8px;
            vertical-align: top;
        }
        .meta-table td.meta-label {
            font-weight: bold;
            text-align: left;
            width: 120px;
        }
        .meta-table td.meta-colon {
            width: 10px;
            text-align: center;
        }
        .meta-table td.meta-value {
            text-align: left;
        }
        
        /* Table Styles */
        table.report-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            margin-bottom: 35px;
            font-size: 11pt;
        }
        table.report-table th, table.report-table td {
            border: 1px solid #000;
            padding: 8px 10px;
            vertical-align: middle;
        }
        table.report-table th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-transform: uppercase;
            text-align: center;
        }
        
        /* Alignments & Font Utilities */
        .text-center { text-align: center !important; }
        .text-start { text-align: left !important; }
        .text-end { text-align: right !important; }
        .fw-bold { font-weight: bold; }
        .italic { font-style: italic; }
        
        /* Signatures Block */
        .signature-section {
            margin-top: 50px;
            font-size: 11pt;
            page-break-inside: avoid;
        }
        .signature-date {
            text-align: right;
            margin-right: 90px;
            margin-bottom: 8px;
        }
        .signature-mengetahui {
            text-align: center;
            margin-bottom: 25px;
            font-weight: bold;
        }
        .signature-roles {
            display: flex;
            justify-content: space-between;
            padding: 0 40px;
        }
        .signature-col {
            text-align: center;
            width: 220px;
        }
        .signature-space {
            height: 75px;
        }
        .role-title {
            margin: 0;
            font-weight: bold;
        }
        .role-name {
            margin: 0;
            font-weight: bold;
        }
        .role-nip {
            margin: 0;
            font-size: 9.5pt;
        }
        
        /* Interactive controls for browser viewing */
        .control-bar {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 20px;
            padding: 12px;
            background-color: #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            border-radius: 8px;
            max-width: 900px;
            margin-left: auto;
            margin-right: auto;
        }
        .btn-action {
            padding: 8px 24px;
            font-size: 11pt;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.2s ease;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .btn-print {
            background-color: #28a745;
            color: #fff;
        }
        .btn-print:hover {
            background-color: #218838;
        }
        .btn-back {
            background-color: #6c757d;
            color: #fff;
        }
        .btn-back:hover {
            background-color: #5a6268;
        }

        /* Print styling overrides */
        @media print {
            body {
                background-color: #fff;
                margin: 0;
                padding: 0;
                font-size: 11pt;
            }
            .container-print {
                box-shadow: none;
                padding: 0;
                max-width: 100%;
                width: 100%;
            }
            .no-print, .control-bar {
                display: none !important;
            }
            @page {
                size: A4 portrait;
                margin: 20mm 15mm 20mm 15mm;
            }
            table.report-table th {
                background-color: #f2f2f2 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .student-group {
                page-break-inside: avoid;
            }
            tr {
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>

    <div class="control-bar">
        <button onclick="window.print()" class="btn-action btn-print">🖨️ Cetak / Simpan PDF</button>
        <a href="{{ route('guru.rekomendasi') }}" class="btn-action btn-back">Kembali</a>
    </div>

    <div class="container-print">
        
        <!-- Kop Laporan -->
        <div class="kop-laporan">
            <div class="kop-logo">
                <img src="{{ asset('img/logo.png') }}" alt="Logo">
            </div>
            <div class="kop-text">
                <h4>Pemerintah Daerah Kota Cirebon</h4>
                <h4>Dinas Pendidikan</h4>
                <h3>SMP Negeri 6 Kota Cirebon</h3>
                <p>Jalan Elang Raya No. 1, Perumnas, Larangan, Kec. Harjamukti, Kota Cirebon 45144</p>
                <p>Telepon: (0231) 481414 | Surel: smpn6cirebon@gmail.com</p>
            </div>
        </div>
        <div class="kop-line"></div>

        <!-- Judul Laporan & Meta Data -->
        <div class="report-title-container">
            <h3 class="report-title">Laporan Hasil Rekomendasi Pemilihan Jurusan SMK</h3>
            <table class="meta-table">
                <tr>
                    <td class="meta-label">Tanggal Cetak</td>
                    <td class="meta-colon">:</td>
                    <td class="meta-value">{{ now()->isoFormat('D MMMM YYYY') }}</td>
                </tr>
                @if(isset($kelas) && $kelas)
                <tr>
                    <td class="meta-label">Kelas</td>
                    <td class="meta-colon">:</td>
                    <td class="meta-value">Kelas {{ $kelas }}</td>
                </tr>
                @endif
            </table>
        </div>

        <!-- Tabel Laporan -->
        <table class="report-table">
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 25%;">Nama Siswa</th>
                    <th style="width: 10%;">Kelas</th>
                    <th style="width: 25%;">Jurusan Rekomendasi</th>
                    <th style="width: 20%;">Sekolah</th>
                    <th style="width: 10%;">Nilai Preferensi</th>
                    <th style="width: 5%;">Ranking</th>
                </tr>
            </thead>
            @php $no = 1; @endphp
            @forelse($siswa as $s)
                @php
                    $rekomendasi = $s->hasilRekomendasi->whereIn('ranking', [1, 2, 3])->sortBy('ranking');
                    $rowCount = $rekomendasi->count();
                    if ($rowCount == 0) $rowCount = 1;
                @endphp
                <tbody class="student-group">
                    @if($rekomendasi->isNotEmpty())
                        @foreach($rekomendasi as $index => $r)
                            <tr>
                                @if($index === 0)
                                    <td rowspan="{{ $rowCount }}" class="text-center">{{ $no++ }}</td>
                                    <td rowspan="{{ $rowCount }}" class="text-start fw-bold">{{ $s->nama }}</td>
                                    <td rowspan="{{ $rowCount }}" class="text-center">{{ $s->kelas }}</td>
                                @endif
                                <td class="text-start">{{ $r->jurusan->nama_jurusan }}</td>
                                <td class="text-start">
                                    @if($r->jurusan->sekolahs->isNotEmpty())
                                        {{ $r->jurusan->sekolahs->pluck('nama_sekolah')->join(', ') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="text-center fw-bold">{{ number_format($r->nilai_preferensi, 4) }}</td>
                                <td class="text-center">{{ $r->ranking }}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td class="text-center">{{ $no++ }}</td>
                            <td class="text-start fw-bold">{{ $s->nama }}</td>
                            <td class="text-center">{{ $s->kelas }}</td>
                            <td colspan="4" class="text-center italic text-muted">Belum diproses</td>
                        </tr>
                    @endif
                </tbody>
            @empty
                <tbody>
                    <tr>
                        <td colspan="7" class="text-center italic text-muted">Data kosong.</td>
                    </tr>
                </tbody>
            @endforelse
        </table>

        <!-- Bagian Tanda Tangan -->
        <div class="signature-section">
            <div class="signature-row-date">
                Cirebon, ....................
            </div>
            <div class="signature-row-mengetahui">
                Mengetahui,
            </div>
            <div class="signature-row-roles">
                <div class="signature-col">
                    <p class="role-title">Guru BK</p>
                    <div class="signature-space"></div>
                    <p class="role-name">(...........................)</p>
                    <p class="role-nip">NIP. ........................</p>
                </div>
                <div class="signature-col">
                    <p class="role-title">Kepala Sekolah</p>
                    <div class="signature-space"></div>
                    <p class="role-name">(...........................)</p>
                    <p class="role-nip">NIP. ........................</p>
                </div>
            </div>
        </div>

    </div>

</body>
</html>
