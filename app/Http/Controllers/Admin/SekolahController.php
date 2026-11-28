<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sekolah;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class SekolahController extends Controller
{
    public function index(Request $request)
    {
        $search  = $request->search;

        $sekolah = Sekolah::with('jurusans')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_sekolah', 'like', '%' . $search . '%')
                      ->orWhere('alamat', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('nama_sekolah')
            ->get();

        return view('admin.sekolah.index', compact('sekolah', 'search'));
    }

    public function create()
    {
        $jurusan = Jurusan::all();
        return view('admin.sekolah.create', compact('jurusan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_sekolah' => 'required|unique:sekolah,nama_sekolah',
            'alamat'       => 'required',
            'jurusans'     => 'nullable|array',
            'jurusans.*'   => 'exists:jurusan,id_jurusan'
        ], [
            'nama_sekolah.required' => 'Nama Sekolah wajib diisi.',
            'nama_sekolah.unique'   => 'Data tersebut sudah digunakan.',
            'alamat.required'       => 'Alamat wajib diisi.',
        ]);

        try {
            $sekolah = Sekolah::create([
                'nama_sekolah' => $request->nama_sekolah,
                'alamat'       => $request->alamat
            ]);

            if ($request->has('jurusans')) {
                $sekolah->jurusans()->sync($request->jurusans);
            }

            return redirect()->route('sekolah.index')->with('success', 'Data sekolah berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menambahkan data sekolah: ' . $e->getMessage())->withInput();
        }
    }

    public function edit($id)
    {
        $sekolah = Sekolah::with('jurusans')->findOrFail($id);
        $jurusan = Jurusan::all();
        $selectedJurusans = $sekolah->jurusans->pluck('id_jurusan')->toArray();

        return view('admin.sekolah.edit', compact('sekolah', 'jurusan', 'selectedJurusans'));
    }

    public function update(Request $request, $id)
    {
        $sekolah = Sekolah::findOrFail($id);

        $request->validate([
            'nama_sekolah' => 'required|unique:sekolah,nama_sekolah,' . $id . ',id_sekolah',
            'alamat'       => 'required',
            'jurusans'     => 'nullable|array',
            'jurusans.*'   => 'exists:jurusan,id_jurusan'
        ], [
            'nama_sekolah.required' => 'Nama Sekolah wajib diisi.',
            'nama_sekolah.unique'   => 'Data tersebut sudah digunakan.',
            'alamat.required'       => 'Alamat wajib diisi.',
        ]);

        try {
            $sekolah->update([
                'nama_sekolah' => $request->nama_sekolah,
                'alamat'       => $request->alamat
            ]);

            $syncData = $request->input('jurusans', []);
            $sekolah->jurusans()->sync($syncData);

            return redirect()->route('sekolah.index')->with('success', 'Data sekolah berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui data sekolah: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $sekolah = Sekolah::findOrFail($id);
            $sekolah->jurusans()->detach();
            $sekolah->delete();
            return redirect()->route('sekolah.index')->with('success', 'Data sekolah berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->route('sekolah.index')->with('error', 'Gagal menghapus data sekolah: ' . $e->getMessage());
        }
    }
}
