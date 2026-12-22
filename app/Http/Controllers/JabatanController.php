<?php

namespace App\Http\Controllers;

use App\Models\jabatanModel;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JabatanController extends Controller
{
    // menampilkan data jabatan
    public function index()
    {
        $jabatan = jabatanModel::all();

        return view('halaman.jabatan', ['jabatan' => $jabatan]);
    }

    // menampilkan form tambah jabatan
    public function create()
    {
        return view('tambahJabatan');
    }

    // menyimpan data jabatan
   public function store(Request $request)
    {
        $request->validate(
            [
                'nama_jabatan' => 'required|string|max:100|unique:jabatan,nama_jabatan',
            ],
            [
                'nama_jabatan.required' => 'Nama jabatan wajib diisi.',
                'nama_jabatan.max' => 'Nama jabatan maksimal 100 karakter.',
                'nama_jabatan.unique' => 'Nama jabatan tersebut sudah terdaftar. Silakan gunakan nama jabatan yang lain.',
            ]
        );

        jabatanModel::create([
            'nama_jabatan' => $request->nama_jabatan,
        ]);

        return redirect()->route('jabatan.index')->with('success', 'Data jabatan baru berhasil ditambahkan.');
    }

    // menampilkan form edit jabatan
    public function edit($id)
    {
        $jabatan = jabatanModel::findOrFail($id);

        return view('editJabatan', compact('jabatan'));
    }

    // mengupdate data jabatan
public function update(Request $request, $id)
    {
        $request->validate(
            [
                'nama_jabatan' => 'required|string|max:100|unique:jabatan,nama_jabatan,' . $id,
            ],
            [
                'nama_jabatan.required' => 'Nama jabatan wajib diisi.',
                'nama_jabatan.max' => 'Nama jabatan maksimal 100 karakter.',
                'nama_jabatan.unique' => 'Nama jabatan tersebut sudah terdaftar. Silakan gunakan nama jabatan yang lain.',
            ]
        );

        $jabatan = jabatanModel::findOrFail($id);
        $jabatan->update([
            'nama_jabatan' => $request->nama_jabatan,
        ]);

        return redirect()->route('jabatan.index')->with('success', 'Data jabatan berhasil diperbarui.');
    }

    // menghapus data jabatan
    public function destroy($id)
    {
        $jabatan = jabatanModel::findOrFail($id);
        $jabatan->delete();

        return redirect()
            ->route('jabatan.index')
            ->with('success', 'Jabatan berhasil dihapus.');

    }
}
