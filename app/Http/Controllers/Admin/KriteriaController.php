<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kriteria;
use Illuminate\Http\Request;

class KriteriaController extends Controller
{
    public function index(Request $request)
    {
        $search   = $request->search;

        $kriteria = Kriteria::when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kode_kriteria', 'like', '%' . $search . '%')
                      ->orWhere('nama_kriteria', 'like', '%' . $search . '%')
                      ->orWhere('keterangan', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('kode_kriteria')
            ->get();

        return view('admin.kriteria.index', compact('kriteria', 'search'));
    }

    public function create()
    {
        return view('admin.kriteria.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_kriteria' => 'required|unique:kriteria,kode_kriteria',
            'nama_kriteria' => 'required',
            'atribut'       => 'required|in:benefit,cost',
            'keterangan'    => 'nullable'
        ], [
            'kode_kriteria.required' => 'Kode Kriteria wajib diisi.',
            'kode_kriteria.unique'   => 'Data tersebut sudah digunakan.',
            'nama_kriteria.required' => 'Nama Kriteria wajib diisi.',
            'atribut.required'       => 'Silakan pilih salah satu pilihan.',
            'atribut.in'             => 'Silakan pilih salah satu pilihan.',
        ]);

        try {
            Kriteria::create($request->all());
            return redirect()->route('kriteria.index')->with('success', 'Data kriteria berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menambahkan data kriteria: ' . $e->getMessage())->withInput();
        }
    }

    public function edit($id)
    {
        $kriteria = Kriteria::findOrFail($id);
        return view('admin.kriteria.edit', compact('kriteria'));
    }

    public function update(Request $request, $id)
    {
        $kriteria = Kriteria::findOrFail($id);

        $request->validate([
            'kode_kriteria' => 'required|unique:kriteria,kode_kriteria,' . $id . ',id_kriteria',
            'nama_kriteria' => 'required',
            'atribut'       => 'required|in:benefit,cost',
            'keterangan'    => 'nullable'
        ], [
            'kode_kriteria.required' => 'Kode Kriteria wajib diisi.',
            'kode_kriteria.unique'   => 'Data tersebut sudah digunakan.',
            'nama_kriteria.required' => 'Nama Kriteria wajib diisi.',
            'atribut.required'       => 'Silakan pilih salah satu pilihan.',
            'atribut.in'             => 'Silakan pilih salah satu pilihan.',
        ]);

        try {
            $kriteria->update($request->all());
            return redirect()->route('kriteria.index')->with('success', 'Data kriteria berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui data kriteria: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $kriteria = Kriteria::findOrFail($id);
            $kriteria->delete();
            return redirect()->route('kriteria.index')->with('success', 'Data kriteria berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->route('kriteria.index')->with('error', 'Gagal menghapus data kriteria: ' . $e->getMessage());
        }
    }
}
