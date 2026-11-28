<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\Jurusan;
use App\Models\Kriteria;
use App\Models\BobotKriteria;
use App\Models\HasilRekomendasi;
use App\Models\Admin;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'guru'      => Guru::count(),
            'siswa'     => Siswa::count(),
            'jurusan'   => Jurusan::count(),
            'kriteria'  => Kriteria::count(),
            'ahp_done'  => BobotKriteria::count() > 0,
            'saw_done'  => HasilRekomendasi::count() > 0,
        ];

        return view('admin.dashboard', compact('stats'));
    }

    public function profil()
    {
        $id_admin = session('id_admin');
        $admin = Admin::findOrFail($id_admin);
        return view('admin.profil', compact('admin'));
    }

    public function updateProfil(Request $request)
    {
        $id_admin = session('id_admin');
        $admin = Admin::findOrFail($id_admin);
        
        
        $request->validate([
            'nama'     => 'required',
            'email'    => 'required|email|unique:admin,email,' . $id_admin . ',id_admin',
            'username' => 'required|unique:admin,username,' . $id_admin . ',id_admin',
            'password' => 'nullable|min:6|confirmed'
        ], [
            'nama.required'      => 'Nama wajib diisi.',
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
                'email'    => $request->email,
                'username' => $request->username,
            ];

            if ($request->filled('password')) {
                $data['password'] = \Illuminate\Support\Facades\Hash::make($request->password);
            }

            $admin->update($data);

            session([
                'nama'     => $admin->nama,
                'username' => $admin->username
            ]);

            return redirect()->back()->with('success', 'Profil Anda berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui profil: ' . $e->getMessage())->withInput();
        }
    }
}