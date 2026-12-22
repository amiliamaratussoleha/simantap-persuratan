<?php

namespace App\Http\Controllers;

use App\Models\mahasiswaModel as MahasiswaModel;
// use Symfony\Component\HttpFoundation\Response;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class mahasiswaController extends Controller
{
    //
    // public function index()
    // {
    //     $mhs = mahasiswaModel::with('user')->get();
    //     return view('halaman.mahasiswa', ['mhs' => $mhs]);
    // }

    public function index()
    {
        $mhs = MahasiswaModel::leftJoin('users', 'mahasiswa.users_id', '=', 'users.id')
            ->select('mahasiswa.*', 'users.name as nama', 'users.email')
        // ->orderBy('mahasiswa.nim')
            ->get();

        return view('halaman.mahasiswa', ['mhs' => $mhs]);
    }

    public function create()
    {
        $users = User::whereDoesntHave('mahasiswa')->orderBy('name')->get();

        return view('tambahMahasiswa', compact('users'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'users_id' => 'required|exists:users,id|unique:mahasiswa,users_id',
            'nim' => 'required|unique:mahasiswa,nim',
            'alamat' => 'required',
            'tgl_lahir' => 'required|date',
            'tempat_lahir' => 'required',
            'j_kel' => 'required|in:L,P',
            'no_telp' => 'required|numeric',
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        // Menyimpan foto jika diunggah
        if ($request->hasFile('foto')) {
            $validatedData['foto'] = $request->file('foto')
                ->store('foto-mahasiswa', 'public');
        }

        // Menyimpan data mahasiswa
        MahasiswaModel::create($validatedData);

        return redirect()
            ->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $mahasiswa = MahasiswaModel::findOrFail($id);

        $users = User::orderBy('name')->get();
        $users = User::whereDoesntHave('mahasiswa')
            ->orWhere('id', $mahasiswa->users_id)
            ->orderBy('name')
            ->get();

        return view('editMahasiswa', compact('mahasiswa', 'users'));
    }

    // Menyimpan perubahan data
    public function update(Request $request, $id)
    {
        $mahasiswa = MahasiswaModel::findOrFail($id);

        $validatedData = $request->validate([
            // 'users_id' => [
            //     'required',
            //     'exists:users,id',
            //     Rule::unique('mahasiswa', 'users_id')
            //         ->ignore($mahasiswa->id),
            // ],
            'nim' => [
                'required',
                'string',
                'max:20',
                Rule::unique('mahasiswa', 'nim')
                    ->ignore($mahasiswa->id),
            ],
            'alamat' => 'required',
            'tgl_lahir' => 'required|date',
            'tempat_lahir' => 'required',
            'j_kel' => 'required|in:L,P',
            'no_telp' => 'required|numeric',
            'foto' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        $fotoLama = $mahasiswa->foto; // Simpan nama file foto lama

        if ($request->hasFile('foto')) {
            $validatedData['foto'] = $request->file('foto')
                ->store('foto-mahasiswa', 'public');
        }

        // Update data mahasiswa
        $mahasiswa->update($validatedData);

        // Hapus foto lama setelah data berhasil diperbarui
        if ($request->hasFile('foto') && $fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        return redirect()
            ->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }
    //     // Menghapus foto lama jika ada foto baru yang diunggah

    //     if ($request->hasFile('foto')) {
    //         // Hapus foto lama jika ada
    //         if ($mahasiswa->foto &&
    //             Storage::disk('public')->exists($mahasiswa->foto)) {
    //             Storage::disk('public')->delete($mahasiswa->foto);
    //         }

    //         // Simpan foto baru
    //         $validated['foto'] = $request->file('foto')
    //             ->store('foto-mahasiswa', 'public');
    //     } else {
    //         // pertahankan foto lama jika tidak ada foto baru yang diunggah
    //         unset($validated['foto']);
    //     }

    //     $mahasiswa->update($validatedData);

    //     return redirect()
    //         ->route('mahasiswa.index')
    //         ->with('success', 'Data mahasiswa berhasil diperbarui.');
    // }

    // Menghapus data
    public function destroy($id)
    {
        $mahasiswa = MahasiswaModel::findOrFail($id);

        if ($mahasiswa->foto) {
            Storage::disk('public')->delete($mahasiswa->foto);
        }

        $mahasiswa->delete();

        return redirect()
            ->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil dihapus.');
    }

    public function pdf()
    {
        $mhs = MahasiswaModel::leftJoin(
            'users',
            'mahasiswa.users_id',
            '=',
            'users.id'
        )
            ->select('mahasiswa.*', 'users.name as nama')
            ->get();

        $pdf = Pdf::loadView('pdf.mahasiswa', compact('mhs'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-data-mahasiswa.pdf');
    }

    public function cetakPdf()
    {
        $mhs = MahasiswaModel::with('user')->get();

        $pdf = Pdf::loadView('pdf.mahasiswa', compact('mhs'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-data-mahasiswa.pdf');
    }
}
