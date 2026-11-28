<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $kelas  = $request->kelas;

        $siswa = Siswa::when($search, function ($query) use ($search) {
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

        return view('admin.siswa.index', compact('siswa', 'kelas', 'search'));
    }


    public function create()
    {
        return view('admin.siswa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nis'      => 'required|unique:siswa,nis',
            'nama'     => 'required',
            'jk'       => 'required',
            'kelas'    => 'required|in:9A,9B,9C,9D,9E,9F,9G,9H,9I,9J,9K',
            'password' => 'required|min:6',
        ], [
            'nis.required'      => 'NIS wajib diisi.',
            'nis.unique'        => 'Data tersebut sudah digunakan.',
            'nama.required'     => 'Nama Siswa wajib diisi.',
            'jk.required'       => 'Silakan pilih salah satu pilihan.',
            'kelas.required'    => 'Silakan pilih salah satu pilihan.',
            'kelas.in'          => 'Silakan pilih salah satu pilihan.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal :min karakter.',
        ]);

        try {
            Siswa::create([
                'nis'      => $request->nis,
                'nama'     => $request->nama,
                'jk'       => $request->jk,
                'kelas'    => $request->kelas,
                'username' => $request->nis,
                'password' => Hash::make($request->password),
            ]);

            return redirect()
                ->route('siswa.index')
                ->with('success', 'Data siswa berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menambahkan data siswa: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function edit($id)
    {
        $siswa = Siswa::findOrFail($id);

        return view(
            'admin.siswa.edit',
            compact('siswa')
        );
    }

    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $request->validate([
            'nis'      => 'required|unique:siswa,nis,' . $id . ',id_siswa',
            'nama'     => 'required',
            'jk'       => 'required',
            'kelas'    => 'required|in:9A,9B,9C,9D,9E,9F,9G,9H,9I,9J,9K',
            'password' => 'nullable|min:6',
        ], [
            'nis.required'   => 'NIS wajib diisi.',
            'nis.unique'     => 'Data tersebut sudah digunakan.',
            'nama.required'  => 'Nama Siswa wajib diisi.',
            'jk.required'    => 'Silakan pilih salah satu pilihan.',
            'kelas.required' => 'Silakan pilih salah satu pilihan.',
            'kelas.in'       => 'Silakan pilih salah satu pilihan.',
            'password.min'   => 'Password minimal :min karakter.',
        ]);

        try {
            $data = [
                'nis'      => $request->nis,
                'nama'     => $request->nama,
                'jk'       => $request->jk,
                'kelas'    => $request->kelas,
                'username' => $request->nis,
            ];

            if ($request->filled('password')) {
                $data['password'] = Hash::make($request->password);
            }

            $siswa->update($data);

            return redirect()
                ->route('siswa.index')
                ->with('success', 'Data siswa berhasil diupdate');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal memperbarui data siswa: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);

        try {
            DB::beginTransaction();

            // Hapus data relasi terlebih dahulu sebelum menghapus siswa
            DB::table('hasil_rekomendasi')->where('id_siswa', $id)->delete();
            DB::table('penilaian')->where('id_siswa', $id)->delete();

            // Hapus data siswa
            $siswa->delete();

            DB::commit();

            return redirect()
                ->route('siswa.index')
                ->with('success', 'Data siswa berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->route('siswa.index')
                ->with('error', 'Gagal menghapus data siswa: ' . $e->getMessage());
        }
    }
}