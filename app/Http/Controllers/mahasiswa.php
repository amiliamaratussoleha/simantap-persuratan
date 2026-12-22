<?php

namespace App\Http\Controllers;

use App\Models\mahasiswaModel;
use Illuminate\Support\Facades\DB;

class mahasiswa extends Controller
{
    //
    public function index()
    {
        // $siti = DB::select("SELECT * FROM mahasiswa");
        // $siti = DB::table('mahasiswa')->get();
        // return view('halaman.mahasiswa', compact('siti'));
        // $siti = mahasiswaModel::all();
        // return view('halaman.mahasiswa', compact('siti'));
        $mhs = mahasiswaModel::all();

        return view('halaman.mahasiswa', ['mhs' => $mhs]);
    }
}
