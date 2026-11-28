<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Penilaian;
use App\Models\Siswa;

class PenilaianController extends Controller
{
    public function create($id_siswa)
    {
        $siswa = Siswa::findOrFail($id_siswa);

        $penilaian = Penilaian::where(
            'id_siswa',
            $id_siswa
        )->first();

        return view(
            'guru.penilaian',
            compact('siswa', 'penilaian')
        );
    }

    public function store(Request $request, $id_siswa)
    {
        $siswa = Siswa::findOrFail($id_siswa);

        $request->validate([
            'penilaian_guru' => 'required|integer|between:1,5',
        ], [
            'penilaian_guru.required' => 'Penilaian Guru wajib diisi.',
            'penilaian_guru.integer'  => 'Silakan pilih salah satu pilihan.',
            'penilaian_guru.between'  => 'Silakan pilih salah satu pilihan.',
        ]);

        try {
            $penilaian = Penilaian::where(
                'id_siswa',
                $id_siswa
            )->first();

            if ($penilaian) {

                $penilaian->update([
                    'penilaian_guru' => $request->penilaian_guru,
                ]);

            } else {

                Penilaian::create([
                    'id_siswa'        => $id_siswa,
                    'minat'           => 0,
                    'akademik'        => 0,
                    'prestasi'        => 0,
                    'lingkungan'      => 0,
                    'penilaian_guru'  => $request->penilaian_guru,
                    'ekstrakurikuler' => 0,
                ]);

            }

            return redirect()
                ->route('guru.siswa')
                ->with(
                    'success',
                    'Penilaian guru untuk ' .
                    $siswa->nama .  
                    ' berhasil disimpan.'
                );
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menyimpan penilaian: ' . $e->getMessage());
        }
    }
}