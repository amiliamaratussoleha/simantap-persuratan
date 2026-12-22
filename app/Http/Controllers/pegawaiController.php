<?php

namespace App\Http\Controllers;

use App\Models\jabatanModel;
use App\Models\pegawaiModel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class pegawaiController extends Controller
{
    // menampilkan data pegawai
    public function index()
    {
        $pegawai = pegawaiModel::with('user', 'jabatan')->get();

        return view('halaman.pegawai', compact('pegawai'));
    }

    // menampilkan form tambah pegawai
    public function create()
    {
        $users = User::whereDoesntHave('pegawai')
            ->orderBy('name')
            ->get();

        // mengambil seluruh data jabatan
        $jabatan = jabatanModel::orderBy('nama_jabatan')->get();

        return view('tambahPegawai', compact('users', 'jabatan'));
    }

    // menyimpan data pegawai
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nip' => [
                'required',
                'string',
                'max:50',
                Rule::unique('pegawai', 'nip'),
            ],
            'users_id' => [
                'required',
                'exists:users,id',
                Rule::unique('pegawai', 'users_id'),
            ],
            'jabatan_id' => 'required|exists:jabatan,id',
            'alamat' => 'required|string|max:255',
            'j_kel' => 'required|in:L,P',
            'no_telp' => 'required|string|max:20',
        ]);

        pegawaiModel::create($validatedData);

        $this->sinkronRolePegawai($validatedData['users_id'], $validatedData['jabatan_id']);

        return redirect()
            ->route('pegawai.index')
            ->with('success', 'Data pegawai berhasil ditambahkan.');
    }

    // menampilkan form edit pegawai
    public function edit($id)
    {
        $pegawai = pegawaiModel::findOrFail($id);

        $users = User::whereDoesntHave('pegawai')
            ->orWhere('id', $pegawai->users_id)
            ->orderBy('name')
            ->get();

        $jabatan = jabatanModel::orderBy('nama_jabatan')->get();

        return view('editPegawai', compact('pegawai', 'users', 'jabatan'));
    }

    // mengupdate data pegawai
    public function update(Request $request, $id)
    {
        $pegawai = pegawaiModel::findOrFail($id);

        $validatedData = $request->validate([
            'nip' => [
                'required',
                'string',
                'max:50',
                Rule::unique('pegawai', 'nip')
                    ->ignore($pegawai->getKey(), $pegawai->getKeyName()),
            ],
            'users_id' => [
                'required',
                'exists:users,id',
                Rule::unique('pegawai', 'users_id')
                    ->ignore($pegawai->getKey(), $pegawai->getKeyName()),
            ],
            'jabatan_id' => 'required|exists:jabatan,id',
            'alamat' => 'required|string|max:255',
            'j_kel' => 'required|in:L,P',
            'no_telp' => 'required|string|max:20',
        ]);

        $pegawai->update($validatedData);

        $this->sinkronRolePegawai($validatedData['users_id'], $validatedData['jabatan_id']);

        return redirect()
            ->route('pegawai.index')
            ->with('success', 'Data pegawai berhasil diperbarui.');
    }

    // menghapus data pegawai
    public function destroy($id)
    {
        $pegawai = pegawaiModel::findOrFail($id);
        $pegawai->delete();

        return redirect()
            ->route('pegawai.index')
            ->with('success', 'Data pegawai berhasil dihapus.');
    }

    private function sinkronRolePegawai($userId, $jabatanId)
    {
        $jabatan = jabatanModel::find($jabatanId);
        $user = User::find($userId);

        if ($jabatan && $user && $user->role !== 'admin') {
            // Cek apakah nama jabatan mengandung kata 'petugas' atau 'persuratan'
            if (str_contains(strtolower($jabatan->nama_jabatan), 'petugas') ||
                str_contains(strtolower($jabatan->nama_jabatan), 'persuratan')) {
                $user->update(['role' => 'petugas']);
            } else {
                $user->update(['role' => 'pegawai']);
            }
        }
    }
}
