<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kriteria;
use App\Models\PerbandinganKriteria;
use App\Models\BobotKriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AHPController extends Controller
{
    private $ri = [
        1 => 0.00,
        2 => 0.00,
        3 => 0.58,
        4 => 0.90,
        5 => 1.12,
        6 => 1.24,
        7 => 1.32,
        8 => 1.41,
        9 => 1.45,
        10 => 1.49
    ];

    public function index()
    {
        $kriteria = Kriteria::orderBy('kode_kriteria')->get();
        
        // Fetch existing comparisons if any
        $comparisons = [];
        $existing = PerbandinganKriteria::all();
        foreach ($existing as $item) {
            $comparisons[$item->kriteria_1][$item->kriteria_2] = $item->nilai_perbandingan;
        }

        return view('admin.ahp.index', compact('kriteria', 'comparisons'));
    }

    public function hitung(Request $request)
    {
        $kriteria = Kriteria::orderBy('kode_kriteria')->get();
        $n = count($kriteria);

        if ($n < 2) {
            return back()->with('error', 'Jumlah kriteria harus minimal 2 untuk melakukan AHP.');
        }

        $request->validate([
            'nilai' => 'required|array|size:' . (($n * ($n - 1)) / 2),
        ], [
            'nilai.required' => 'Silakan lengkapi semua nilai perbandingan.',
            'nilai.array'    => 'Data perbandingan tidak valid.',
            'nilai.size'     => 'Silakan lengkapi semua nilai perbandingan.',
        ]);

        // 1. Build the matrix from input
        $matrix = [];
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                if ($i == $j) {
                    $matrix[$i][$j] = 1.0;
                }
            }
        }

        $inputData = $request->input('nilai', []);

        // Populate matrix from request
        foreach ($kriteria as $i => $k1) {
            foreach ($kriteria as $j => $k2) {
                if ($i < $j) {
                    $key = $k1->id_kriteria . '_' . $k2->id_kriteria;
                    $val = isset($inputData[$key]) ? floatval($inputData[$key]) : 1.0;
                    $matrix[$i][$j] = $val;
                    $matrix[$j][$i] = 1.0 / $val;
                }
            }
        }

        // 2. Sum columns
        $colSums = array_fill(0, $n, 0.0);
        for ($j = 0; $j < $n; $j++) {
            for ($i = 0; $i < $n; $i++) {
                $colSums[$j] += $matrix[$i][$j];
            }
        }

        // 3. Normalize matrix and calculate weights (eigenvector)
        $normMatrix = [];
        $weights = array_fill(0, $n, 0.0);
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $normMatrix[$i][$j] = $matrix[$i][$j] / $colSums[$j];
                $weights[$i] += $normMatrix[$i][$j];
            }
            $weights[$i] = $weights[$i] / $n; // Average of row
        }

        // 4. Calculate Consistency
        // Multiply original matrix by weights: M * w
        $mw = array_fill(0, $n, 0.0);
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $mw[$i] += $matrix[$i][$j] * $weights[$j];
            }
        }

        // Calculate lambda max
        $lambdaRatios = [];
        $lambdaMax = 0.0;
        for ($i = 0; $i < $n; $i++) {
            $lambdaRatios[$i] = $mw[$i] / $weights[$i];
            $lambdaMax += $lambdaRatios[$i];
        }
        $lambdaMax = $lambdaMax / $n;

        // Calculate CI and CR
        $ci = ($lambdaMax - $n) / ($n - 1);
        $riValue = isset($this->ri[$n]) ? $this->ri[$n] : 1.49;
        $cr = $riValue > 0 ? $ci / $riValue : 0.0;

        $isConsistent = ($cr < 0.1);

        // If consistent, save comparisons and weights to DB
        if ($isConsistent) {
            DB::transaction(function () use ($kriteria, $matrix, $weights, $cr) {
                // Clear old comparisons
                PerbandinganKriteria::query()->delete();
                // Clear old weights
                BobotKriteria::query()->delete();

                // Save comparisons
                $n = count($kriteria);
                for ($i = 0; $i < $n; $i++) {
                    for ($j = 0; $j < $n; $j++) {
                        if ($i < $j) {
                            PerbandinganKriteria::create([
                                'kriteria_1' => $kriteria[$i]->id_kriteria,
                                'kriteria_2' => $kriteria[$j]->id_kriteria,
                                'nilai_perbandingan' => $matrix[$i][$j]
                            ]);
                        }
                    }
                }

                // Save weights
                for ($i = 0; $i < $n; $i++) {
                    BobotKriteria::create([
                        'id_kriteria' => $kriteria[$i]->id_kriteria,
                        'bobot' => $weights[$i],
                        'cr' => $cr
                    ]);
                }
            });
        }

        // Simpan data perhitungan ke session untuk ditampilkan di view hasil
        session([
            'ahp_result' => [
                'kriteria'   => $kriteria->toArray(),
                'matrix'     => $matrix,
                'colSums'    => $colSums,
                'normMatrix' => $normMatrix,
                'weights'    => $weights,
                'lambdaMax'  => $lambdaMax,
                'ci'         => $ci,
                'riValue'    => $riValue,
                'cr'         => $cr,
                'isConsistent' => $isConsistent,
            ]
        ]);

        if ($isConsistent) {
            return redirect()->route('admin.ahp.hasil')
                ->with('success', 'Perbandingan AHP berhasil disimpan! Bobot kriteria telah dihitung. CR = ' . number_format($cr, 4) . ' (Konsisten ✓)');
        } else {
            return redirect()->route('admin.ahp.hasil')
                ->with('warning', 'Perbandingan TIDAK KONSISTEN! CR = ' . number_format($cr, 4) . ' ≥ 0.10. Silakan perbaiki nilai perbandingan Anda.');
        }
    }

    /**
     * Tampilkan halaman hasil perhitungan AHP (membaca dari session setelah redirect).
     */
    public function hasilRedirect()
    {
        $result = session('ahp_result');

        if (!$result) {
            return redirect()->route('admin.ahp.index')
                ->with('warning', 'Belum ada hasil perhitungan AHP. Silakan lakukan perbandingan terlebih dahulu.');
        }

        // Konversi array kriteria kembali ke collection-like object
        $kriteria = collect($result['kriteria'])->map(fn($k) => (object) $k);

        $matrix     = $result['matrix'];
        $colSums    = $result['colSums'];
        $normMatrix = $result['normMatrix'];
        $weights    = $result['weights'];
        $lambdaMax  = $result['lambdaMax'];
        $ci         = $result['ci'];
        $riValue    = $result['riValue'];
        $cr         = $result['cr'];
        $isConsistent = $result['isConsistent'];

        // Hapus session agar tidak muncul lagi saat refresh
        session()->forget('ahp_result');

        return view('admin.ahp.hasil', compact(
            'kriteria', 'matrix', 'colSums', 'normMatrix',
            'weights', 'lambdaMax', 'ci', 'riValue', 'cr', 'isConsistent'
        ));
    }

    public function bobot()
    {
        $bobots = BobotKriteria::with('kriteria')->get();
        $cr = $bobots->first() ? $bobots->first()->cr : null;

        return view('admin.ahp.bobot', compact('bobots', 'cr'));
    }
}
