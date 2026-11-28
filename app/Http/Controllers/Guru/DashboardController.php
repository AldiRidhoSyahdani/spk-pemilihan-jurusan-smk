<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlah_siswa = Siswa::count();

        $siswa = Siswa::with([
            'penilaian',
            'hasilRekomendasi'
        ])->get();

        return view('guru.dashboard', compact(
            'jumlah_siswa',
            'siswa'
        ));
    }

    public function siswa(Request $request)
    {
        $kelas = $request->kelas;
        $search = $request->search;

        $siswa = Siswa::with('penilaian')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama', 'like', '%' . $search . '%')
                      ->orWhere('nis', 'like', '%' . $search . '%')
                      ->orWhere('username', 'like', '%' . $search . '%');
                });
            })
            ->when($kelas, function ($query) use ($kelas) {
                $query->where('kelas', $kelas);
            })
            ->orderBy('kelas')
            ->orderBy('nama')
            ->get();

        return view('guru.siswa', compact('siswa', 'kelas', 'search'));
    }

    public function rekomendasi(Request $request)
    {
        $kelas = $request->kelas;

        $siswa = Siswa::with([
            'hasilRekomendasi' => function ($q) {
                $q->with('jurusan.sekolahs')
                  ->orderBy('ranking');
            }
        ])
        ->when($kelas, function ($query) use ($kelas) {
            $query->where('kelas', $kelas);
        })
        ->orderBy('kelas')
        ->orderBy('nama')
        ->get();

        return view('guru.rekomendasi', compact('siswa', 'kelas'));
    }

    public function cetak(Request $request)
    {
        $kelas = $request->kelas;

        $siswa = Siswa::with([
            'hasilRekomendasi' => function ($q) {
                $q->with('jurusan.sekolahs')
                  ->orderBy('ranking');
            }
        ])
        ->when($kelas, function ($query) use ($kelas) {
            $query->where('kelas', $kelas);
        })
        ->orderBy('kelas')
        ->orderBy('nama')
        ->get();

        return view('guru.cetak', compact('siswa', 'kelas'));
    }

    public function detailSekolah($id_siswa, Request $request)
    {
        $kelas = $request->input('kelas');
        $siswa = Siswa::with(['hasilRekomendasi' => function ($q) {
            $q->with('jurusan.sekolahs')->orderBy('ranking');
        }])->findOrFail($id_siswa);

        return view('guru.detail-sekolah', compact('siswa', 'kelas'));
    }



    public function profil()
    {
        $id_guru = session('id_guru');

        $guru = \App\Models\Guru::findOrFail($id_guru);

        return view('guru.profil', compact('guru'));
    }

    public function updateProfil(Request $request)
    {
        $id_guru = session('id_guru');

        $guru = \App\Models\Guru::findOrFail($id_guru);

        $request->validate([
            'nama'     => 'required',
            'jk'       => 'required|in:L,P',
            'email'    => 'required|email|unique:guru,email,' . $id_guru . ',id_guru',
            'username' => 'required|unique:guru,username,' . $id_guru . ',id_guru',
            'password' => 'nullable|min:6|confirmed'
        ], [
            'nama.required'      => 'Nama wajib diisi.',
            'jk.required'        => 'Silakan pilih salah satu pilihan.',
            'jk.in'              => 'Silakan pilih salah satu pilihan.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Data tersebut sudah digunakan.',
            'username.required'  => 'Username wajib diisi.',
            'username.unique'    => 'Data tersebut sudah digunakan.',
            'password.min'       => 'Password minimal :min karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        try {
            $data = [
                'nama'     => $request->nama,
                'jk'       => $request->jk,
                'email'    => $request->email,
                'username' => $request->username,
            ];

            if ($request->filled('password')) {
                $data['password'] = \Illuminate\Support\Facades\Hash::make(
                    $request->password
                );
            }

            $guru->update($data);

            session([
                'nama' => $guru->nama,
                'username' => $guru->username
            ]);

            return redirect()
                ->back()
                ->with('success', 'Profil Anda berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui profil: ' . $e->getMessage())->withInput();
        }
    }
}