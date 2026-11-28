<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Penilaian;

class KuesionerController extends Controller
{    
    public function index()
    {
        $id_siswa = session('id_siswa');

        $penilaian = Penilaian::where('id_siswa', $id_siswa)->first();

        return view('siswa.kuesioner', compact('penilaian'));
    }

    public function store(Request $request)
    {
        $id_siswa = session('id_siswa');

        // ==========================
        // VALIDASI MINAT & LINGKUNGAN
        // ==========================
        $rules = [];
        $messages = [];
        for ($i = 1; $i <= 13; $i++) {
            $rules["minat_$i"] = 'required|integer|between:1,5';
            $messages["minat_$i.required"] = "Pertanyaan minat nomor $i wajib diisi.";
            $messages["minat_$i.integer"] = "Silakan pilih salah satu pilihan.";
            $messages["minat_$i.between"] = "Silakan pilih salah satu pilihan.";
        }
        for ($i = 1; $i <= 5; $i++) {
            $rules["lingk_$i"] = 'required|integer|between:1,5';
            $messages["lingk_$i.required"] = "Pertanyaan lingkungan nomor " . ($i + 13) . " wajib diisi.";
            $messages["lingk_$i.integer"] = "Silakan pilih salah satu pilihan.";
            $messages["lingk_$i.between"] = "Silakan pilih salah satu pilihan.";
        }
        $request->validate($rules, $messages);

        // ==========================
        // HITUNG NILAI MINAT (C1)
        // ==========================
        $sumMinat = 0;

        for ($i = 1; $i <= 13; $i++) {
            $sumMinat += $request->input("minat_$i");
        }

        // Maksimum skor = 13 x 5 = 65
        $scoreMinat = round(($sumMinat / 65) * 100, 2);

        // ==========================
        // HITUNG NILAI LINGKUNGAN (C4)
        // ==========================
        $sumLingkungan = 0;

        for ($i = 1; $i <= 5; $i++) {
            $sumLingkungan += $request->input("lingk_$i");
        }

        // Maksimum skor = 5 x 5 = 25
        $scoreLingkungan = round(($sumLingkungan / 25) * 100, 2);

        // ==========================
        // SIMPAN KE DATABASE
        // ==========================
        try {
            $dataToSave = [
                'minat' => $scoreMinat,
                'akademik' => Penilaian::where('id_siswa', $id_siswa)->value('akademik') ?? 0,
                'prestasi' => Penilaian::where('id_siswa', $id_siswa)->value('prestasi') ?? 0,
                'lingkungan' => $scoreLingkungan,
                'penilaian_guru' => Penilaian::where('id_siswa', $id_siswa)->value('penilaian_guru') ?? 0,
                'ekstrakurikuler' => Penilaian::where('id_siswa', $id_siswa)->value('ekstrakurikuler') ?? 0,
            ];

            for ($i = 1; $i <= 13; $i++) {
                $dataToSave["minat_$i"] = (int) $request->input("minat_$i");
            }

            Penilaian::updateOrCreate(
                [
                    'id_siswa' => $id_siswa
                ],
                $dataToSave
            );

            return redirect()
                ->route('siswa.dashboard')
                ->with('success', 'Kuesioner berhasil disimpan.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menyimpan kuesioner: ' . $e->getMessage());
        }
    }
}