<?php

use App\Http\Controllers\ProfileController;
use App\Exports\MahasiswaExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\mahasiswaController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\pegawaiController; // <-- Ubah 'P' jadi huruf kecil sesuai nama file
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KirimEmailController;
use App\Http\Controllers\SuratKeluarController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth; // <-- Tambahkan ini

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {

    $user = Auth::user();
    $role = $user->role instanceof \BackedEnum ? $user->role->value : ($user->role ?? 'user');

    $jumlahMahasiswa = DB::table('mahasiswa')->count();

    $jumlahSuratKeluar = DB::table('surat_keluar')
        ->where('status', 'terkirim')
        ->count();

    $jumlahSuratMasuk = DB::table('surat_keluar_kepada')
        ->join('surat_keluar', 'surat_keluar_kepada.surat_id', '=', 'surat_keluar.id')
        ->where('surat_keluar_kepada.users_id', $user->id)
        ->where('surat_keluar.status_persetujuan', 'disetujui')
        ->count();

    if (in_array(strtolower((string) $role), ['admin', 'petugas'])) {
        // Admin & Petugas: hitung semua surat yang sudah disetujui
        $jumlahArsip = DB::table('surat_keluar')
            ->where('status_persetujuan', 'disetujui')
            ->count();
    } else {
        // Mahasiswa / User biasa: hitung hanya surat miliknya (yang ia kirim atau ia terima)
        $jumlahArsip = DB::table('surat_keluar')
            ->where('status_persetujuan', 'disetujui')
            ->where(function ($query) use ($user) {
                $query->where('users_id', $user->id)
                      ->orWhereExists(function ($sub) use ($user) {
                          $sub->select(DB::raw(1))
                              ->from('surat_keluar_kepada')
                              ->whereColumn('surat_keluar_kepada.surat_id', 'surat_keluar.id')
                              ->where('surat_keluar_kepada.users_id', $user->id);
                      });
            })
            ->count();
    }

    // Hitung jumlah surat keluar per bulan (Jan-Des) di tahun berjalan
    $suratPerBulanRaw = DB::table('surat_keluar')
        ->select(DB::raw('MONTH(created_at) as bulan'), DB::raw('COUNT(*) as total'))
        ->whereYear('created_at', date('Y'))
        ->groupBy(DB::raw('MONTH(created_at)'))
        ->pluck('total', 'bulan')
        ->toArray();

    $dataBulanan = [];
    for ($i = 1; $i <= 12; $i++) {
        $dataBulanan[] = $suratPerBulanRaw[$i] ?? 0;
    }

    return view('halaman.dashboard', compact(
        'jumlahMahasiswa',
        'jumlahSuratKeluar',
        'jumlahSuratMasuk',
        'jumlahArsip',
        'dataBulanan'
    ));

})->middleware(['auth', 'verified'])->name('dashboard');

// Membaca surat menggunakan token tanpa login
Route::get('/surat-dibaca/{token}', [SuratKeluarController::class, 'baca'])
    ->name('surat.baca');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
  
    Route::get('kirim-email', [KirimEmailController::class, 'create'])->name('kirim-email.create');
    Route::post('kirim-email', [KirimEmailController::class, 'store'])->middleware('throttle:10,1')->name('kirim-email.store');

    // Surat Keluar
    Route::get('/surat-keluar', [SuratKeluarController::class, 'create'])->name('surat-keluar.create');
    Route::post('/surat-keluar', [SuratKeluarController::class, 'store'])->name('surat-keluar.store');

    // Riwayat Keluar
    Route::get('/riwayat-keluar', [SuratKeluarController::class, 'index']) ->name('riwayat-keluar.index');
    Route::get('/riwayat-keluar/{id}', [SuratKeluarController::class, 'detail'])
    ->name('riwayat-keluar.detail');

    Route::get('/persetujuan-surat', [SuratKeluarController::class, 'persetujuan'])
    ->middleware('role:admin,petugas')
    ->name('persetujuan-surat.index');

    Route::post('/persetujuan-surat/{id}/setujui', [SuratKeluarController::class, 'setujui'])
    ->middleware('role:admin,petugas')
    ->name('persetujuan-surat.setujui');

    Route::post('/persetujuan-surat/{id}/tolak', [SuratKeluarController::class, 'tolak'])
    ->middleware('role:admin,petugas')
    ->name('persetujuan-surat.tolak');

    // Surat Masuk
    Route::get('/surat-masuk', [SuratKeluarController::class, 'suratMasuk'])->name('surat-masuk.index');

    // Cetak / Download PDF Surat Resmi
    Route::get('/surat/{id}/cetak-pdf', [SuratKeluarController::class, 'cetakPdf'])
        ->name('surat.cetak-pdf');

    Route::delete('/riwayat-keluar/{id}', [SuratKeluarController::class, 'destroy'])
        ->name('riwayat-keluar.destroy');

    Route::post('/switch-akun', function (\Illuminate\Http\Request $request) {
        $user = \App\Models\User::findOrFail($request->user_id);
        \Illuminate\Support\Facades\Auth::login($user);
        return redirect()->route('dashboard')->with('success', 'Berhasil beralih ke akun ' . $user->name);
    })->name('switch.akun');

});

Route::middleware('role:admin')
    ->group(function () {
        Route::get('/jabatan', [JabatanController::class, 'index'])->name('jabatan.index');
        Route::get('/jabatan/create', [JabatanController::class, 'create'])->name('jabatan.create');
        Route::post('/jabatan', [JabatanController::class, 'store'])->name('jabatan.store');
        Route::get('/jabatan/{id}/edit', [JabatanController::class, 'edit'])->name('jabatan.edit');
        Route::put('/jabatan/{id}', [JabatanController::class, 'update'])->name('jabatan.update');
        Route::delete('/jabatan/{id}', [JabatanController::class, 'destroy'])->name('jabatan.destroy');

        Route::get('/pegawai', [pegawaiController::class, 'index'])->name('pegawai.index');
        Route::get('/pegawai/create', [pegawaiController::class, 'create'])->name('pegawai.create');
        Route::post('/pegawai', [pegawaiController::class, 'store'])->name('pegawai.store');
        Route::get('/pegawai/{id}/edit', [pegawaiController::class, 'edit'])->name('pegawai.edit');
        Route::put('/pegawai/{id}', [pegawaiController::class, 'update'])->name('pegawai.update');
        Route::delete('/pegawai/{id}', [pegawaiController::class, 'destroy'])->name('pegawai.destroy');

        Route::get('/mhs', [mahasiswaController::class, 'index'])->name('mahasiswa.index');
        Route::get('/mhs/create', [mahasiswaController::class, 'create'])->name('mahasiswa.create');
        Route::post('/mhs', [mahasiswaController::class, 'store'])->name('mahasiswa.store');
        Route::get('/mhs/{id}/edit', [mahasiswaController::class, 'edit'])->name('mahasiswa.edit');
        Route::put('/mhs/{id}', [mahasiswaController::class, 'update'])->name('mahasiswa.update');
        Route::delete('/mhs/{id}', [mahasiswaController::class, 'destroy'])->name('mahasiswa.destroy');
        Route::get('/mhs/export', function () {
            return Excel::download(
                new MahasiswaExport,
                'data-mahasiswa.xlsx'
            );
        })->name('mahasiswa.export');
        Route::get('/mhs/pdf', [mahasiswaController::class, 'pdf'])->name('mhs.pdf');
    });

require __DIR__.'/auth.php';