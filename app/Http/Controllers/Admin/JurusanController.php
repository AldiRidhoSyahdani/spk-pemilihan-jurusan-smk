<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class JurusanController extends Controller
{
    public function index(Request $request)
    {
        $search  = $request->search;

        $jurusan = Jurusan::when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kode_jurusan', 'like', '%' . $search . '%')
                      ->orWhere('nama_jurusan', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('kode_jurusan')
            ->get();

        return view('admin.jurusan.index', compact('jurusan', 'search'));
    }

    public function create()
    {
        return view('admin.jurusan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_jurusan' => 'required|unique:jurusan,kode_jurusan',
            'nama_jurusan' => 'required',
            'deskripsi'    => 'nullable'
        ], [
            'kode_jurusan.required' => 'Kode Jurusan wajib diisi.',
            'kode_jurusan.unique'   => 'Data tersebut sudah digunakan.',
            'nama_jurusan.required' => 'Nama Jurusan wajib diisi.',
        ]);

        try {
            Jurusan::create($request->all());
            return redirect()->route('jurusan.index')->with('success', 'Data jurusan berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menambahkan data jurusan: ' . $e->getMessage())->withInput();
        }
    }

    public function edit($id)
    {
        $jurusan = Jurusan::findOrFail($id);
        return view('admin.jurusan.edit', compact('jurusan'));
    }

    public function update(Request $request, $id)
    {
        $jurusan = Jurusan::findOrFail($id);

        $request->validate([
            'kode_jurusan' => 'required|unique:jurusan,kode_jurusan,' . $id . ',id_jurusan',
            'nama_jurusan' => 'required',
            'deskripsi'    => 'nullable'
        ], [
            'kode_jurusan.required' => 'Kode Jurusan wajib diisi.',
            'kode_jurusan.unique'   => 'Data tersebut sudah digunakan.',
            'nama_jurusan.required' => 'Nama Jurusan wajib diisi.',
        ]);

        try {
            $jurusan->update($request->all());
            return redirect()->route('jurusan.index')->with('success', 'Data jurusan berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui data jurusan: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $jurusan = Jurusan::findOrFail($id);
            $jurusan->delete();
            return redirect()->route('jurusan.index')->with('success', 'Data jurusan berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->route('jurusan.index')->with('error', 'Gagal menghapus data jurusan: ' . $e->getMessage());
        }
    }
}
