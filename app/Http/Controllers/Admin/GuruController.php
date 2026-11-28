<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class GuruController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $role   = $request->role;

        $guru = Guru::when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama', 'like', '%' . $search . '%')
                      ->orWhere('nip', 'like', '%' . $search . '%')
                      ->orWhere('email', 'like', '%' . $search . '%')
                      ->orWhere('username', 'like', '%' . $search . '%');
                });
            })
            ->when($role, function ($query) use ($role) {
                $query->where('role', $role);
            })
            ->orderBy('nama')
            ->get();

        return view('admin.guru.index', compact('guru', 'search', 'role'));
    }

    public function create()
    {
        return view('admin.guru.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:255',
            'nip'      => 'required|string|max:30|unique:guru,nip',
            'jk'       => 'required|in:L,P',
            'email'    => 'required|email|unique:guru,email',
            'role'     => 'required',
            'password' => 'required|min:6',
        ], [
            'nama.required'     => 'Nama Guru wajib diisi.',
            'nip.required'      => 'NIP wajib diisi.',
            'nip.unique'        => 'Data tersebut sudah digunakan.',
            'jk.required'       => 'Silakan pilih salah satu pilihan.',
            'jk.in'             => 'Silakan pilih salah satu pilihan.',
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'email.unique'      => 'Data tersebut sudah digunakan.',
            'role.required'     => 'Silakan pilih salah satu pilihan.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal :min karakter.',
        ]);

        try {
            Guru::create([
                'nama'     => $request->nama,
                'nip'      => $request->nip,
                'jk'       => $request->jk,
                'email'    => $request->email,
                'role'     => $request->role,
                'username' => $request->nip,
                'password' => Hash::make($request->password),
            ]);

            return redirect()
                ->route('guru.index')
                ->with('success', 'Data guru berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menambahkan data guru: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function edit($id)
    {
        $guru = Guru::findOrFail($id);

        return view('admin.guru.edit', compact('guru'));
    }

    public function update(Request $request, $id)
    {
        $guru = Guru::findOrFail($id);

        $request->validate([
            'nama'     => 'required|string|max:255',
            'nip'      => 'required|string|max:30|unique:guru,nip,' . $id . ',id_guru',
            'jk'       => 'required|in:L,P',
            'email'    => 'required|email|unique:guru,email,' . $id . ',id_guru',
            'role'     => 'required',
            'password' => 'nullable|min:6',
        ], [
            'nama.required'  => 'Nama Guru wajib diisi.',
            'nip.required'   => 'NIP wajib diisi.',
            'nip.unique'     => 'Data tersebut sudah digunakan.',
            'jk.required'    => 'Silakan pilih salah satu pilihan.',
            'jk.in'          => 'Silakan pilih salah satu pilihan.',
            'email.required' => 'Email wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
            'email.unique'   => 'Data tersebut sudah digunakan.',
            'role.required'  => 'Silakan pilih salah satu pilihan.',
            'password.min'   => 'Password minimal :min karakter.',
        ]);

        try {
            $data = [
                'nama'     => $request->nama,
                'nip'      => $request->nip,
                'jk'       => $request->jk,
                'email'    => $request->email,
                'role'     => $request->role,
                'username' => $request->nip,
            ];

            if ($request->filled('password')) {
                $data['password'] = Hash::make($request->password);
            }

            $guru->update($data);

            return redirect()
                ->route('guru.index')
                ->with('success', 'Data guru berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal memperbarui data guru: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $guru = Guru::findOrFail($id);
            $guru->delete();

            return redirect()
                ->route('guru.index')
                ->with('success', 'Data guru berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()
                ->route('guru.index')
                ->with('error', 'Gagal menghapus data guru: ' . $e->getMessage());
        }
    }
}