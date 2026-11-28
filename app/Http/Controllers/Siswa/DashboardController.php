<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\HasilRekomendasi;
use App\Models\Penilaian;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $id_siswa = session('id_siswa');
        $siswa = Siswa::findOrFail($id_siswa);
        
        $penilaian = Penilaian::where('id_siswa', $id_siswa)->first();
        $sudah_kuesioner = $penilaian && $penilaian->minat !== null && $penilaian->lingkungan !== null;

        $hasil = HasilRekomendasi::with('jurusan.sekolahs')
            ->where('id_siswa', $id_siswa)
            ->orderBy('ranking')
            ->get();

        return view('siswa.dashboard', compact('siswa', 'sudah_kuesioner', 'hasil'));
    }

    public function rekomendasi()
    {
        $id_siswa = session('id_siswa');
        $siswa = Siswa::findOrFail($id_siswa);
        
        $hasil = HasilRekomendasi::with('jurusan.sekolahs')
            ->where('id_siswa', $id_siswa)
            ->orderBy('ranking')
            ->get();

        return view('siswa.rekomendasi', compact('siswa', 'hasil'));
    }

    public function profil()
    {
        $id_siswa = session('id_siswa');
        $siswa = Siswa::findOrFail($id_siswa);
        return view('siswa.profil', compact('siswa'));
    }

    public function updateProfil(Request $request)
    {
        $id_siswa = session('id_siswa');
        $siswa = Siswa::findOrFail($id_siswa);

        $request->validate([
            'nama'     => 'required',
            'jk'       => 'required|in:L,P',
            'kelas'    => 'required',
            'username' => 'required|unique:siswa,username,' . $id_siswa . ',id_siswa',
            'password' => 'nullable|min:6|confirmed'
        ], [
            'nama.required'      => 'Nama wajib diisi.',
            'jk.required'        => 'Silakan pilih salah satu pilihan.',
            'jk.in'              => 'Silakan pilih salah satu pilihan.',
            'kelas.required'     => 'Silakan pilih salah satu pilihan.',
            'username.required'  => 'Username wajib diisi.',
            'username.unique'    => 'Data tersebut sudah digunakan.',
            'password.min'       => 'Password minimal :min karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        try {
            $data = [
                'nama'     => $request->nama,
                'jk'       => $request->jk,
                'kelas'    => $request->kelas,
                'username' => $request->username,
            ];

            if ($request->filled('password')) {
                $data['password'] = \Illuminate\Support\Facades\Hash::make($request->password);
            }

            $siswa->update($data);

            // Update session name if changed
            session(['nama' => $siswa->nama, 'username' => $siswa->username]);

            return redirect()->back()->with('success', 'Profil Anda berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui profil: ' . $e->getMessage())->withInput();
        }
    }
}
