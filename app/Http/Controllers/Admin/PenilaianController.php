<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Penilaian;
use App\Models\Siswa;
use App\Models\Jurusan;
use App\Models\BobotKriteria;
use App\Models\HasilRekomendasi;

class PenilaianController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $kelas  = $request->input('kelas');

        $siswa = Siswa::with(['penilaian'])
            ->when($search, function ($query) use ($search) {
                $query->where('nama', 'like', '%' . $search . '%');
            })
            ->when($kelas, function ($query) use ($kelas) {
                $query->where('kelas', $kelas);
            })
            ->orderBy('kelas')
            ->orderBy('nama')
            ->get();

        return view('admin.nilai.index', compact('siswa', 'kelas', 'search'));
    }

    public function input($id_siswa)
    {
        $siswa = Siswa::findOrFail($id_siswa);
        $penilaian = Penilaian::where('id_siswa', $id_siswa)->first();

        return view('admin.nilai.input', compact('siswa', 'penilaian'));
    }

    public function simpan(Request $request, $id_siswa)
    {
        $siswa = Siswa::findOrFail($id_siswa);

        $request->validate([
            'minat'          => 'required|numeric|min:0|max:100',
            'akademik'       => 'required|numeric|min:0|max:100',
            'prestasi'       => 'required|in:Ya,Tidak',
            'lingkungan'     => 'required|numeric|min:0|max:100',
            'ekstrakurikuler'=> 'required|in:Ya,Tidak',
        ], [
            'minat.required'           => 'Nilai Minat wajib diisi.',
            'minat.numeric'            => 'Nilai Minat harus berupa angka.',
            'minat.min'                => 'Nilai Minat minimal :min.',
            'minat.max'                => 'Nilai Minat maksimal :max.',
            'akademik.required'        => 'Nilai Akademik wajib diisi.',
            'akademik.numeric'         => 'Nilai Akademik harus berupa angka.',
            'akademik.min'             => 'Nilai Akademik minimal :min.',
            'akademik.max'             => 'Nilai Akademik maksimal :max.',
            'prestasi.required'        => 'Prestasi wajib dipilih.',
            'prestasi.in'              => 'Silakan pilih salah satu pilihan.',
            'lingkungan.required'      => 'Nilai Faktor Lingkungan wajib diisi.',
            'lingkungan.numeric'       => 'Nilai Faktor Lingkungan harus berupa angka.',
            'lingkungan.min'           => 'Nilai Faktor Lingkungan minimal :min.',
            'lingkungan.max'           => 'Nilai Faktor Lingkungan maksimal :max.',
            'ekstrakurikuler.required' => 'Ekstrakurikuler wajib dipilih.',
            'ekstrakurikuler.in'       => 'Silakan pilih salah satu pilihan.',
        ]);

        $prestasiVal = $request->prestasi === 'Ya' ? 100 : 50;
        $ekstrakurikulerVal = $request->ekstrakurikuler === 'Ya' ? 100 : 50;

        $penilaian = Penilaian::where('id_siswa', $id_siswa)->first();

        if ($penilaian) {
            $penilaian->update([
                'minat'           => $request->minat,
                'akademik'        => $request->akademik,
                'prestasi'        => $prestasiVal,
                'lingkungan'      => $request->lingkungan,
                'ekstrakurikuler' => $ekstrakurikulerVal,
            ]);
        } else {
            Penilaian::create([
                'id_siswa'        => $id_siswa,
                'minat'           => $request->minat,
                'akademik'        => $request->akademik,
                'prestasi'        => $prestasiVal,
                'lingkungan'      => $request->lingkungan,
                'penilaian_guru'  => 0,
                'ekstrakurikuler' => $ekstrakurikulerVal,
            ]);
        }

        return redirect()
            ->route('admin.nilai.index')
            ->with(
                'success',
                'Nilai siswa ' . $siswa->nama . ' berhasil disimpan.'
            );
    }

    /**
     * Tampilkan halaman proses perhitungan SAW secara rinci (tanpa menyimpan ke DB).
     * Digunakan sebagai dokumentasi implementasi skripsi.
     */
    public function prosesSAW(Request $request)
    {
        // =====================================================================
        // LANGKAH 1: Ambil bobot kriteria AHP dari database (C1 - C6)
        // =====================================================================
        $bobots = BobotKriteria::with('kriteria')->orderBy('id_bobot')->get();
        if ($bobots->isEmpty()) {
            return redirect()
                ->route('admin.nilai.index')
                ->with('error', 'Perhitungan SAW gagal. Silakan lakukan perhitungan AHP terlebih dahulu.');
        }

        $weights = [];
        foreach ($bobots as $b) {
            $weights[$b->kriteria->kode_kriteria] = (float) $b->bobot;
        }

        $students = Siswa::with('penilaian')->orderBy('kelas')->orderBy('nama')->get();
        $jurusans = Jurusan::all();

        if ($jurusans->isEmpty()) {
            return redirect()
                ->route('admin.nilai.index')
                ->with('error', 'Perhitungan SAW gagal. Data jurusan masih kosong.');
        }

        $crits = ['C1', 'C2', 'C3', 'C4', 'C5', 'C6'];

        // =====================================================================
        // Kumpulkan semua data per-siswa untuk ditampilkan di halaman proses
        // =====================================================================
        $prosesData = [];

        foreach ($students as $student) {
            $p = $student->penilaian;
            if (!$p) continue;

            // LANGKAH 2: Skor mentah
            $s1 = (float) ($p->minat          ?? 0);
            $s2 = (float) ($p->akademik        ?? 0);
            $s3 = (float) ($p->prestasi        ?? 0);
            $s4 = (float) ($p->lingkungan      ?? 0);
            $s5 = (float) ($p->penilaian_guru  ?? 0) * 20;
            $s6 = (float) ($p->ekstrakurikuler ?? 0);

            $rawScores = [
                'C1' => $s1, 'C2' => $s2, 'C3' => $s3,
                'C4' => $s4, 'C5' => $p->penilaian_guru ?? 0, 'C6' => $s6,
            ];

            // LANGKAH 3: Matriks Keputusan (Rating Fuzzy per jurusan)
            $matrix = [];
            foreach ($jurusans as $jurusan) {
                $code = $jurusan->kode_jurusan;
                $matrix[$jurusan->id_jurusan] = [
                    'nama'  => $jurusan->nama_jurusan,
                    'kode'  => $code,
                    'C1'    => $this->getMinatRating($p, $code),
                    'C2'    => $this->getAkademikRating($s2, $code),
                    'C3'    => $this->getPrestasiRating($s3, $code),
                    'C4'    => $this->getLingkunganRating($s4, $code),
                    'C5'    => $this->getPenilaianGuruRating($s5, $code),
                    'C6'    => $this->getEkstrakurikulerRating($s6, $code),
                ];
            }

            // LANGKAH 4: Nilai maksimum kolom untuk normalisasi
            $colMaxes = array_fill_keys($crits, 1e-9);
            foreach ($matrix as $row) {
                foreach ($crits as $c) {
                    if ($row[$c] > $colMaxes[$c]) $colMaxes[$c] = $row[$c];
                }
            }

            // Matriks ternormalisasi
            $normalized = [];
            foreach ($matrix as $id_jurusan => $row) {
                $nr = ['nama' => $row['nama'], 'kode' => $row['kode']];
                foreach ($crits as $c) {
                    $nr[$c] = $row[$c] / $colMaxes[$c];
                }
                $normalized[$id_jurusan] = $nr;
            }

            // LANGKAH 5: Nilai preferensi Vi = Σ(wj * rij)
            $results = [];
            foreach ($normalized as $id_jurusan => $nr) {
                $Vi = 0.0;
                $detail = [];
                foreach ($crits as $c) {
                    $contrib = $weights[$c] * $nr[$c];
                    $Vi += $contrib;
                    $detail[$c] = $contrib;
                }
                $results[$id_jurusan] = [
                    'id_jurusan' => $id_jurusan,
                    'nama'       => $nr['nama'],
                    'kode'       => $nr['kode'],
                    'Vi'         => $Vi,
                    'detail'     => $detail,
                ];
            }

            // Urutkan berdasarkan Vi tertinggi
            uasort($results, fn($a, $b) => $b['Vi'] <=> $a['Vi']);

            // Beri nomor ranking
            $rank = 1;
            foreach ($results as &$r) {
                $r['ranking'] = $rank++;
            }
            unset($r);

            $prosesData[] = [
                'siswa'      => $student,
                'rawScores'  => $rawScores,
                'matrix'     => $matrix,
                'colMaxes'   => $colMaxes,
                'normalized' => $normalized,
                'results'    => $results,
                'best'       => array_values($results)[0],
            ];
        }

        return view('admin.saw.proses', compact(
            'bobots', 'weights', 'jurusans', 'crits', 'prosesData'
        ));
    }

    /**
     * Simpan hasil perhitungan SAW ke tabel hasil_rekomendasi.
     * Dipanggil dari tombol "Simpan Hasil Rekomendasi" di halaman proses.
     */
    public function simpanSAW(Request $request)
    {
        return $this->hitungSAW($request);
    }

    /**
     * Jalankan perhitungan SAW dan simpan langsung ke database.
     * (Digunakan oleh tombol Hitung Ulang SAW di halaman Hasil).
     */
    public function hitungSAW(Request $request)
    {
        // =====================================================================
        // LANGKAH 1: Ambil bobot kriteria AHP dari database (C1 - C6)
        // =====================================================================
        $bobots = BobotKriteria::with('kriteria')->get();
        if ($bobots->isEmpty()) {
            return redirect()
                ->route('admin.nilai.index')
                ->with('error', 'Perhitungan SAW gagal. Silakan lakukan perhitungan perbandingan kriteria AHP terlebih dahulu untuk mendapatkan bobot kriteria.');
        }

        // Simpan bobot kriteria dalam array: ['C1' => 0.44, 'C2' => 0.26, ...]
        $weights = [];
        foreach ($bobots as $b) {
            $weights[$b->kriteria->kode_kriteria] = (float) $b->bobot;
        }

        $students = Siswa::with('penilaian')->get();
        $jurusans = Jurusan::all();

        if ($jurusans->isEmpty()) {
            return redirect()
                ->route('admin.nilai.index')
                ->with('error', 'Perhitungan SAW gagal. Data jurusan masih kosong.');
        }

        $processedCount = 0;

        foreach ($students as $student) {
            $p = $student->penilaian;
            if (!$p) {
                continue; // Lewati siswa yang belum memiliki data penilaian
            }

            // =====================================================================
            // LANGKAH 2: Ambil skor mentah kriteria siswa
            // C5 (Penilaian Guru) dikalikan 20 agar skalanya setara 0-100 (dari 1-5)
            // =====================================================================
            $s1 = (float) ($p->minat          ?? 0);
            $s2 = (float) ($p->akademik        ?? 0);
            $s3 = (float) ($p->prestasi        ?? 0);
            $s4 = (float) ($p->lingkungan      ?? 0);
            $s5 = (float) ($p->penilaian_guru  ?? 0) * 20;
            $s6 = (float) ($p->ekstrakurikuler ?? 0);

            // =====================================================================
            // LANGKAH 3: Pembentukan Matriks Keputusan (Fuzzyfikasi / Rating Kecocokan)
            // Mengonversi nilai mentah siswa menjadi rating kecocokan bertingkat (1-5)
            // khusus untuk setiap kriteria dan setiap jurusan berdasarkan aturan BK.
            // =====================================================================
            $matrix = [];
            foreach ($jurusans as $jurusan) {
                $code = $jurusan->kode_jurusan;
                
                $matrix[$jurusan->id_jurusan] = [
                    'C1' => $this->getMinatRating($p, $code),
                    'C2' => $this->getAkademikRating($s2, $code),
                    'C3' => $this->getPrestasiRating($s3, $code),
                    'C4' => $this->getLingkunganRating($s4, $code),
                    'C5' => $this->getPenilaianGuruRating($s5, $code),
                    'C6' => $this->getEkstrakurikulerRating($s6, $code),
                ];
            }

            // =====================================================================
            // LANGKAH 4: Normalisasi Matriks Keputusan (Standard SAW Benefit)
            //
            //   r_ij = x_ij / max(x_j)
            //
            // Mencari nilai maksimum kolom untuk setiap kriteria, lalu membagi
            // setiap nilai rating dengan nilai maksimum kolom tersebut.
            // =====================================================================
            $crits = ['C1', 'C2', 'C3', 'C4', 'C5', 'C6'];
            $colMaxes = array_fill_keys($crits, 1e-9); // Epsilon untuk menghindari division by zero
            
            foreach ($matrix as $row) {
                foreach ($crits as $c) {
                    if ($row[$c] > $colMaxes[$c]) {
                        $colMaxes[$c] = $row[$c];
                    }
                }
            }

            // =====================================================================
            // LANGKAH 5: Perankingan & Perhitungan Nilai Preferensi Akhir (Vi)
            //
            //   V_i = Σ (w_j * r_ij)
            //
            // Mengalikan bobot AHP global dengan nilai ternormalisasi SAW,
            // kemudian menjumlahkannya untuk mendapatkan nilai preferensi total.
            // =====================================================================
            $results = [];
            foreach ($matrix as $id_jurusan => $row) {
                $Vi = 0.0;
                foreach ($crits as $c) {
                    $rij = $row[$c] / $colMaxes[$c];
                    $Vi += $weights[$c] * $rij;
                }
                $results[] = [
                    'id_jurusan' => $id_jurusan,
                    'score'      => $Vi,
                ];
            }

            // Urutkan nilai preferensi dari yang terbesar ke terkecil
            usort($results, fn($a, $b) => $b['score'] <=> $a['score']);

            // Hapus hasil rekomendasi lama siswa ini jika ada
            HasilRekomendasi::where('id_siswa', $student->id_siswa)->delete();

            // Simpan 3 rekomendasi jurusan terbaik (ranking 1, 2, 3)
            $topThree = array_slice($results, 0, 3);
            foreach ($topThree as $index => $item) {
                HasilRekomendasi::create([
                    'id_siswa'         => $student->id_siswa,
                    'id_jurusan'       => $item['id_jurusan'],
                    'nilai_preferensi' => round($item['score'], 6),
                    'ranking'          => $index + 1,
                ]);
            }

            $processedCount++;
        }

        if ($processedCount === 0) {
            return redirect()
                ->route('admin.nilai.index')
                ->with('warning', 'Tidak ada siswa yang dapat diproses. Pastikan semua siswa sudah memiliki data penilaian lengkap.');
        }

        return redirect()
            ->route('admin.saw.hasil')
            ->with('success', "Perhitungan SAW berhasil diselesaikan untuk {$processedCount} siswa.");
    }

    public function hasilSAW(Request $request)
    {
        $kelas = $request->input('kelas');

        $siswa = Siswa::with(['penilaian', 'hasilRekomendasi' => function ($q) {
                $q->with('jurusan.sekolahs')->orderBy('ranking');
            }])
            ->when($kelas, function ($query) use ($kelas) {
                $query->where('kelas', $kelas);
            })
            ->orderBy('kelas')
            ->orderBy('nama')
            ->get();

        $total_siswa = Siswa::count();
        $sudah_proses = Siswa::has('hasilRekomendasi')->count();

        return view('admin.saw.hasil', compact('siswa', 'total_siswa', 'sudah_proses', 'kelas'));
    }

    public function detailSekolah($id_siswa, Request $request)
    {
        $kelas = $request->input('kelas');
        $siswa = Siswa::with(['hasilRekomendasi' => function ($q) {
            $q->with('jurusan.sekolahs')->orderBy('ranking');
        }])->findOrFail($id_siswa);

        return view('admin.saw.detail-sekolah', compact('siswa', 'kelas'));
    }

    public function cetak(Request $request)
    {
        $kelas = $request->input('kelas');

        $siswa = Siswa::with(['penilaian', 'hasilRekomendasi' => function ($q) {
                $q->with('jurusan.sekolahs')->orderBy('ranking');
            }])
            ->when($kelas, function ($query) use ($kelas) {
                $query->where('kelas', $kelas);
            })
            ->orderBy('kelas')
            ->orderBy('nama')
            ->get();

        return view('admin.saw.cetak', compact('siswa', 'kelas'));
    }

    // =========================================================================
    // FUNGSI PRIVAT: ATURAN METODE FUZZY RATING KECOCOKAN JURUSAN
    // =========================================================================

    /**
     * Rating kecocokan Minat Siswa (C1) per jurusan berdasarkan jawaban kuesioner minat_1 s/d minat_13.
     * Skala jawaban kuesioner adalah 1 (Sangat Tidak Setuju) sampai 5 (Sangat Setuju).
     *
     * Pemetaan Indikator:
     *   minat_1  (coding/pemrograman)             -> RPL
     *   minat_2  (komputer & jaringan)             -> TKJ
     *   minat_3  (desain grafis, video, animasi)  -> MM
     *   minat_4  (menghitung & mengelola keuangan)-> AKL
     *   minat_5  (dunia bisnis & pemasaran)       -> BD
     *   minat_6  (hotel & pariwisata)              -> PH
     *   minat_7  (memasak & kuliner)               -> TBG
     *   minat_8  (mesin kendaraan mobil)           -> TKR
     *   minat_9  (sepeda motor)                   -> TSM
     *   minat_12 (kesehatan & pengobatan)          -> FAR
     *   minat_13 (membantu & merawat orang lain)   -> KPR
     *
     * Catatan Khusus:
     *   - MPLB: Menggunakan rata-rata minat_4 & minat_5 dari bidang Bisnis & Manajemen karena kuesioner
     *     saat ini belum memiliki pertanyaan khusus administrasi perkantoran.
     *   - minat_10 (mesin industri/elektronik) & minat_11 (praktik teknik/perakitan alat):
     *     Tersimpan sebagai data kuesioner, namun tidak digunakan karena tidak ada jurusan terkait di DB.
     */
    private function getMinatRating($penilaian, string $code): float
    {
        if (!$penilaian) {
            return 3.0;
        }

        $codeUpper = strtoupper($code);
        $val = null;

        switch ($codeUpper) {
            case 'RPL':
                $val = $penilaian->minat_1;
                break;
            case 'TKJ':
                $val = $penilaian->minat_2;
                break;
            case 'MM':
                $val = $penilaian->minat_3;
                break;
            case 'AKL':
                $val = $penilaian->minat_4;
                break;
            case 'BD':
                $val = $penilaian->minat_5;
                break;
            case 'MPLB':
                // Rata-rata minat_4 (keuangan) & minat_5 (bisnis/pemasaran)
                if ($penilaian->minat_4 !== null && $penilaian->minat_5 !== null) {
                    $val = ($penilaian->minat_4 + $penilaian->minat_5) / 2.0;
                }
                break;
            case 'PH':
                $val = $penilaian->minat_6;
                break;
            case 'TBG':
                $val = $penilaian->minat_7;
                break;
            case 'TKR':
                $val = $penilaian->minat_8;
                break;
            case 'TSM':
                $val = $penilaian->minat_9;
                break;
            case 'FAR':
                $val = $penilaian->minat_12;
                break;
            case 'KPR':
                $val = $penilaian->minat_13;
                break;
        }

        if ($val !== null) {
            return (float) $val;
        }

        // Fallback untuk data siswa lama yang belum memiliki minat_1..13 secara spesifik
        $score = (float) ($penilaian->minat ?? 0);
        return $this->getLegacyMinatRating($score, $codeUpper);
    }

    private function getLegacyMinatRating(float $score, string $code): float
    {
        if ($score >= 70) {
            $ratings = [
                'RPL'=>5.0, 'TKJ'=>5.0, 'MM'=>5.0, 'AKL'=>3.0, 'MPLB'=>3.0,
                'BD'=>5.0, 'PH'=>5.0, 'TBG'=>5.0, 'TKR'=>5.0, 'TSM'=>5.0,
                'FAR'=>5.0, 'KPR'=>5.0
            ];
        } elseif ($score >= 50) {
            $ratings = [
                'RPL'=>3.0, 'TKJ'=>3.0, 'MM'=>3.0, 'AKL'=>4.0, 'MPLB'=>4.0,
                'BD'=>4.0, 'PH'=>4.0, 'TBG'=>4.0, 'TKR'=>3.5, 'TSM'=>3.5,
                'FAR'=>4.0, 'KPR'=>4.0
            ];
        } else {
            $ratings = [
                'RPL'=>1.0, 'TKJ'=>1.0, 'MM'=>1.0, 'AKL'=>5.0, 'MPLB'=>5.0,
                'BD'=>3.0, 'PH'=>3.0, 'TBG'=>2.0, 'TKR'=>2.0, 'TSM'=>2.0,
                'FAR'=>3.0, 'KPR'=>3.0
            ];
        }

        return $ratings[$code] ?? 3.0;
    }

    /**
     * Konversi nilai Akademik (C2) siswa ke Fuzzy Rating (1.0 - 5.0) per jurusan.
     * Batas interval disesuaikan dengan sebaran nilai akademik yang homogen tinggi:
     *   - Tinggi : >= 92  (akademik sangat menonjol)
     *   - Sedang : 89-92  (akademik rata-rata angkatan)
     *   - Rendah : < 89   (akademik dasar)
     */
    private function getAkademikRating(float $score, string $code): float
    {
        if ($score >= 92) {
            $ratings = [
                'RPL'=>5.0, 'TKJ'=>4.5, 'MM'=>3.5, 'AKL'=>5.0, 'MPLB'=>4.0,
                'BD'=>4.0, 'PH'=>3.5, 'TBG'=>2.5, 'TKR'=>2.5, 'TSM'=>2.0,
                'FAR'=>5.0, 'KPR'=>5.0
            ];
        } elseif ($score >= 89) {
            $ratings = [
                'RPL'=>3.5, 'TKJ'=>4.0, 'MM'=>4.0, 'AKL'=>4.0, 'MPLB'=>4.0,
                'BD'=>4.0, 'PH'=>4.0, 'TBG'=>3.5, 'TKR'=>3.5, 'TSM'=>3.0,
                'FAR'=>4.0, 'KPR'=>4.0
            ];
        } else {
            $ratings = [
                'RPL'=>1.5, 'TKJ'=>2.5, 'MM'=>4.0, 'AKL'=>1.5, 'MPLB'=>3.0,
                'BD'=>3.0, 'PH'=>4.0, 'TBG'=>5.0, 'TKR'=>5.0, 'TSM'=>5.0,
                'FAR'=>1.5, 'KPR'=>3.0
            ];
        }

        return $ratings[$code] ?? 3.0;
    }

    /**
     * Konversi nilai Prestasi (C3) siswa ke Fuzzy Rating (1.0 - 5.0) per jurusan.
     * Karena seluruh data prestasi bernilai 50, kriteria ini tidak memicu perbedaan.
     */
    private function getPrestasiRating(float $score, string $code): float
    {
        return $score >= 80 ? 5.0 : 3.0;
    }

    /**
     * Konversi nilai Lingkungan (C4) siswa ke Fuzzy Rating (1.0 - 5.0) per jurusan.
     * Batas interval disesuaikan dengan statistik riil di database:
     *   - Tinggi : >= 75  (lingkungan mendukung bidang sosial/perkantoran)
     *   - Sedang : 55-75  (lingkungan moderat/netral)
     *   - Rendah : < 55   (lingkungan mandiri/kurang mendukung interaksi sosial)
     */
    private function getLingkunganRating(float $score, string $code): float
    {
        if ($score >= 75) {
            $ratings = [
                'RPL'=>2.0, 'TKJ'=>2.0, 'MM'=>3.5, 'AKL'=>5.0, 'MPLB'=>5.0,
                'BD'=>4.5, 'PH'=>5.0, 'TBG'=>3.5, 'TKR'=>1.5, 'TSM'=>1.5,
                'FAR'=>3.5, 'KPR'=>4.5
            ];
        } elseif ($score >= 55) {
            $ratings = [
                'RPL'=>3.5, 'TKJ'=>3.5, 'MM'=>4.0, 'AKL'=>4.0, 'MPLB'=>4.0,
                'BD'=>4.0, 'PH'=>4.0, 'TBG'=>4.0, 'TKR'=>3.5, 'TSM'=>3.5,
                'FAR'=>4.0, 'KPR'=>4.0
            ];
        } else {
            $ratings = [
                'RPL'=>5.0, 'TKJ'=>5.0, 'MM'=>4.0, 'AKL'=>1.5, 'MPLB'=>1.5,
                'BD'=>2.5, 'PH'=>1.5, 'TBG'=>3.5, 'TKR'=>5.0, 'TSM'=>5.0,
                'FAR'=>3.5, 'KPR'=>3.0
            ];
        }

        return $ratings[$code] ?? 3.0;
    }

    /**
     * Konversi nilai Penilaian Guru (C5) siswa ke Fuzzy Rating (1.0 - 5.0) per jurusan.
     * Batas interval disesuaikan dengan statistik guru di database:
     *   - Tinggi : >= 95  (sangat direkomendasikan guru BK/Wali Kelas)
     *   - Sedang : 85-95  (direkomendasikan secara memadai)
     *   - Rendah : < 85   (rekomendasi dasar)
     */
    private function getPenilaianGuruRating(float $score, string $code): float
    {
        if ($score >= 95) {
            $ratings = [
                'RPL'=>5.0, 'TKJ'=>4.5, 'MM'=>4.0, 'AKL'=>4.0, 'MPLB'=>4.0,
                'BD'=>4.0, 'PH'=>4.5, 'TBG'=>4.0, 'TKR'=>4.0, 'TSM'=>4.0,
                'FAR'=>5.0, 'KPR'=>5.0
            ];
        } elseif ($score >= 85) {
            $ratings = [
                'RPL'=>4.0, 'TKJ'=>4.0, 'MM'=>4.0, 'AKL'=>4.0, 'MPLB'=>4.0,
                'BD'=>4.0, 'PH'=>4.0, 'TBG'=>4.0, 'TKR'=>4.0, 'TSM'=>4.0,
                'FAR'=>4.0, 'KPR'=>4.0
            ];
        } else {
            $ratings = [
                'RPL'=>2.0, 'TKJ'=>2.0, 'MM'=>4.0, 'AKL'=>3.0, 'MPLB'=>3.0,
                'BD'=>3.0, 'PH'=>3.0, 'TBG'=>4.0, 'TKR'=>4.0, 'TSM'=>4.0,
                'FAR'=>2.0, 'KPR'=>2.0
            ];
        }

        return $ratings[$code] ?? 3.0;
    }

    /**
     * Konversi nilai Ekstrakurikuler (C6) siswa ke Fuzzy Rating (1.0 - 5.0) per jurusan.
     * Skala di database menggunakan 50 (Tidak aktif ekskul) atau 100 (Aktif ekskul).
     */
    private function getEkstrakurikulerRating(float $score, string $code): float
    {
        if ($score >= 80) {
            $ratings = [
                'RPL'=>3.5, 'TKJ'=>4.0, 'MM'=>5.0, 'AKL'=>3.0, 'MPLB'=>3.5,
                'BD'=>4.0, 'PH'=>5.0, 'TBG'=>5.0, 'TKR'=>5.0, 'TSM'=>5.0,
                'FAR'=>3.0, 'KPR'=>4.0
            ];
        } else {
            $ratings = [
                'RPL'=>3.0, 'TKJ'=>3.0, 'MM'=>3.0, 'AKL'=>4.0, 'MPLB'=>3.5,
                'BD'=>3.5, 'PH'=>3.0, 'TBG'=>3.0, 'TKR'=>3.0, 'TSM'=>3.0,
                'FAR'=>4.0, 'KPR'=>3.0
            ];
        }

        return $ratings[$code] ?? 3.0;
    }
}