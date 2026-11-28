<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use App\Models\Guru;
use App\Models\Siswa;

class AuthController extends Controller
{
    // ──────────────────────────────────────────
    //  ADMIN
    // ──────────────────────────────────────────
    public function loginAdmin()
    {
        if (session()->has('role')) {
            return $this->redirectByRole();
        }
        return view('auth.login-admin');
    }

    public function prosesLoginAdmin(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $admin = Admin::where('username', $request->username)->first();

        if (!$admin || !Hash::check($request->password, $admin->password)) {
            return back()->with('error', 'Username atau password Admin salah')->withInput();
        }

        session([
            'role'     => 'admin',
            'id_admin' => $admin->id_admin,
            'nama'     => $admin->nama,
            'username' => $admin->username,
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Selamat datang kembali, ' . $admin->nama . '! Anda berhasil masuk sebagai Admin.');
    }

    // ──────────────────────────────────────────
    //  GURU
    // ──────────────────────────────────────────
    public function loginGuru()
    {
        if (session()->has('role')) {
            return $this->redirectByRole();
        }
        return view('auth.login-guru');
    }

    public function prosesLoginGuru(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $guru = Guru::where('username', $request->username)->first();

        if (!$guru || !Hash::check($request->password, $guru->password)) {
            return back()->with('error', 'Username atau password Guru salah')->withInput();
        }

        session([
            'role'      => 'guru',
            'id_guru'   => $guru->id_guru,
            'nama'      => $guru->nama,
            'username'  => $guru->username,
            'guru_role' => $guru->role, // Wali Kelas or Guru BK
        ]);

        return redirect()->route('guru.dashboard')
            ->with('success', 'Selamat datang, ' . $guru->nama . '! Anda berhasil masuk sebagai Guru.');
    }

    // ──────────────────────────────────────────
    //  SISWA
    // ──────────────────────────────────────────
    public function loginSiswa()
    {
        if (session()->has('role')) {
            return $this->redirectByRole();
        }
        return view('auth.login-siswa');
    }

    public function prosesLoginSiswa(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $siswa = Siswa::where('username', $request->username)->first();

        if (!$siswa || !Hash::check($request->password, $siswa->password)) {
            return back()->with('error', 'Username atau password Siswa salah')->withInput();
        }

        session([
            'role'     => 'siswa',
            'id_siswa' => $siswa->id_siswa,
            'nama'     => $siswa->nama,
            'username' => $siswa->username,
        ]);

        return redirect()->route('siswa.dashboard')
            ->with('success', 'Selamat datang, ' . $siswa->nama . '! Anda berhasil masuk sebagai Siswa.');
    }

    // ──────────────────────────────────────────
    //  LOGOUT
    // ──────────────────────────────────────────
    public function logout()
    {
        $nama = session('nama', 'Pengguna');
        session()->flush();
        return redirect()->route('admin.login')
            ->with('success', 'Anda berhasil keluar. Sampai jumpa, ' . $nama . '!');
    }

    // ──────────────────────────────────────────
    //  HELPER
    // ──────────────────────────────────────────
    private function redirectByRole()
    {
        $role = session('role');
        if ($role === 'admin') return redirect()->route('admin.dashboard');
        if ($role === 'guru')  return redirect()->route('guru.dashboard');
        if ($role === 'siswa') return redirect()->route('siswa.dashboard');
        return redirect()->route('admin.login');
    }
}
