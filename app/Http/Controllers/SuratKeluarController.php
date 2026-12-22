<?php

namespace App\Http\Controllers;

use App\Mail\EmailLangsungMail;
use App\Models\SuratKeluar;
use App\Models\SuratKeluarKepada;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class SuratKeluarController extends Controller
{
    // Menampilkan daftar surat keluar
    // Menampilkan daftar surat keluar (Admin/Petugas lihat semua, user biasa lihat miliknya sendiri)
    public function index(): View
    {
        $user = Auth::user();
        $role = $user->role->value ?? $user->role;

        $query = SuratKeluar::with([
            'pengirim',
            'kepada.penerima',
            'lampiran',
        ])->latest();

        if ($role !== 'petugas') {
            $query->where('users_id', $user->id);
        }

        $surat = $query->get();

        return view('halaman.riwayat-keluar', compact('surat'));
    }

    // Menampilkan daftar surat masuk (dari surat keluar yang sudah disetujui)
    public function suratMasuk(): View
    {
        $suratMasuk = SuratKeluarKepada::with([
            'surat.pengirim',
            'surat.lampiran',
        ])
            ->where('users_id', Auth::id())
            ->whereHas('surat', function ($query) {
                $query->where('status_persetujuan', 'disetujui');
            })
            ->latest()
            ->get();

        return view('halaman.surat-masuk', compact('suratMasuk'));
    }

    public function persetujuan(): View
    {

        $role = Auth::user()->role->value ?? Auth::user()->role;
        if ($role !== 'petugas') {
            abort(403, 'Akses ditolak. Halaman ini khusus Petugas Persuratan.');
        }

        $surat = SuratKeluar::with([
            'pengirim',
            'kepada.penerima',
            'lampiran',
        ])
            ->where('status_persetujuan', 'pending')
            ->latest()
            ->get();

        return view('halaman.persetujuan-surat', compact('surat'));
    }

    // Menampilkan form membuat surat
    public function create(): View
    {
        $users = User::where('id', '!=', Auth::id())
            ->orderBy('name')
            ->get();

        return view('kirim-email.create', compact('users'));
    }

    // Menyimpan surat dan mengirim email
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kepada' => ['required', 'array', 'min:1'],
            'kepada.*' => [
                'required',
                'integer',
                'distinct',
                'exists:users,id',
            ],
            'perihal' => ['required', 'string', 'max:255'],
            'isi_surat' => ['required', 'string', 'max:10000'],
            'lampiran' => ['nullable', 'array', 'max:5'],
            'lampiran.*' => [
                'file',
                'mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png,zip',
                'max:5120',
            ],
        ]);

        /** @var User $pengirim */
        $pengirim = $request->user();
        $files = $request->file('lampiran', []);
        $paths = [];

        try {
            // Simpan surat, penerima, dan lampiran
            $surat = DB::transaction(function () use (
                $validated,
                $pengirim,
                $files,
                &$paths
            ) {
                $surat = SuratKeluar::create([
                    'users_id' => $pengirim->id,
                    'perihal' => $validated['perihal'],
                    'isi_surat' => $validated['isi_surat'],
                    'status' => 'draft',
                ]);

                // Simpan setiap penerima beserta token unik
                foreach ($validated['kepada'] as $userId) {
                    $surat->kepada()->create([
                        'users_id' => $userId,
                        'token' => Str::random(64),
                    ]);
                }

                // Simpan lampiran
                foreach ($files as $file) {
                    $path = $file->store(
                        'lampiran-surat-keluar',
                        'public'
                    );

                    $paths[] = $path;

                    $surat->lampiran()->create([
                        'lampiran' => $path,
                    ]);
                }

                return $surat;
            });

            return redirect()
                ->route('riwayat-keluar.index')
                ->with('success', 'Surat berhasil diajukan dan menunggu persetujuan staf pegawai.');

        } catch (TransportExceptionInterface $exception) {

            Log::error('Gagal mengirim surat keluar.', [
                'user_id' => $pengirim->id,
                'error' => $exception->getMessage(),
            ]);

            // Hapus file yang sudah tersimpan jika pengiriman gagal
            foreach ($paths as $path) {
                Storage::disk('public')->delete($path);
            }

            if (isset($surat)) {
                $surat->update([
                    'status' => 'gagal',
                ]);
            }

            return back()
                ->withInput()
                ->with('error', 'Email gagal dikirim. Periksa konfigurasi email.');
        }
    }

    // Menampilkan detail surat yang dikirim
    public function detail($id): View
    {
        $surat = SuratKeluar::with([
            'pengirim',
            'kepada.penerima',
            'lampiran',
        ])->findOrFail($id);

        return view('halaman.detail-surat', compact('surat'));
    }

    // Membuka surat menggunakan token tanpa login
    // Membuka surat menggunakan token
public function baca(string $token): View
    {
        $penerima = SuratKeluarKepada::with([
            'surat.pengirim',
            'surat.lampiran',
        ])
            ->where('token', $token)
            ->firstOrFail();

        $isPetugasAtauPengirim = Auth::check() && Auth::id() !== (int) $penerima->users_id;

        if (! $penerima->sudah_dibaca && ! $isPetugasAtauPengirim) {
            $penerima->update([
                'sudah_dibaca' => true,
                'dibaca_pada' => now(),
            ]);
        }

        // Jika dibuka dari link email (?from=email) atau belum login -> tampilkan kertas saja tanpa sidebar
        if (request('from') === 'email' || ! Auth::check()) {
            return view('surat.lihat', [
                'surat' => $penerima->surat,
            ]);
        }

        // Jika dibuka langsung dari menu Surat Masuk di dalam portal -> tampilkan dengan sidebar
        return view('surat.lihat-portal', [
            'surat' => $penerima->surat,
        ]);
    }

    public function setujui($id): RedirectResponse
    {

        $role = Auth::user()->role->value ?? Auth::user()->role;
        if ($role !== 'petugas') {
            abort(403, 'Akses ditolak. Halaman ini khusus Petugas Persuratan.');
        }

        $surat = SuratKeluar::with([
            'pengirim',
            'kepada.penerima',
            'lampiran',
        ])->findOrFail($id);

        if ($surat->status_persetujuan !== 'pending') {
            return back()->with('error', 'Surat sudah diproses sebelumnya.');
        }

        // Simpan persetujuan petugas
        $surat->update([
            'status_persetujuan' => 'disetujui',
            'diproses_oleh' => Auth::id(),
            'tanggal_diproses' => now(),
            'catatan_persetujuan' => null,
        ]);

        try {
            $pengirim = $surat->pengirim;

            // Ambil lokasi lampiran yang sudah tersimpan
            $daftarLampiran = $surat->lampiran
                ->pluck('lampiran')
                ->all();

            // Kirim email ke setiap penerima
            foreach ($surat->kepada as $dataPenerima) {
                $penerima = $dataPenerima->penerima;

                if (! $penerima || ! $penerima->email) {
                    throw new \Exception('Email penerima tidak ditemukan.');
                }

                Mail::to($penerima->email)->send(
                    new EmailLangsungMail(
                        subjek: $surat->perihal,
                        pesan: $surat->isi_surat,
                        namaPengirim: $pengirim->name,
                        emailPengirim: $pengirim->email,
                        urlSurat: route('surat.baca', $dataPenerima->token),
                        lampiran: $daftarLampiran,
                    )
                );
            }

            // Email berhasil dikirim
            $surat->update([
                'status' => 'terkirim',
            ]);

            return redirect()
                ->route('persetujuan-surat.index')
                ->with('success', 'Surat berhasil disetujui dan email berhasil dikirim.');

        } catch (\Throwable $exception) {

            Log::error('Gagal mengirim surat setelah persetujuan.', [
                'surat_id' => $surat->id,
                'error' => $exception->getMessage(),
            ]);

            $surat->update([
                'status' => 'gagal',
            ]);

            return redirect()
                ->route('persetujuan-surat.index')
                ->with('error', 'Surat disetujui, tetapi email gagal dikirim. Periksa konfigurasi email.');
        }
    }

    public function tolak(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'catatan_persetujuan' => ['required', 'string', 'max:1000'],
        ]);

        $surat = SuratKeluar::findOrFail($id);

        if ($surat->status_persetujuan !== 'pending') {
            return back()->with('error', 'Surat sudah diproses sebelumnya.');
        }

        $surat->update([
            'status_persetujuan' => 'ditolak',
            'diproses_oleh' => Auth::id(),
            'tanggal_diproses' => now(),
            'catatan_persetujuan' => $request->catatan_persetujuan,
        ]);

        return redirect()->route('persetujuan-surat.index')
            ->with('success', 'Surat berhasil ditolak.');
    }

    // Cetak PDF Surat Resmi dengan Kop Surat Kampus
    // Cetak PDF Surat Resmi dengan Kop Surat Kampus
    public function cetakPdf($id)
    {
        $surat = SuratKeluar::with([
            'pengirim.mahasiswa',
            'pengirim.pegawai',
            'kepada.penerima',
            'lampiran',
        ])->findOrFail($id);

        if ($surat->status_persetujuan !== 'disetujui') {
            return back()->with('error', 'Surat belum disetujui petugas persuratan sehingga belum dapat dicetak.');
        }

        $pdf = Pdf::loadView('pdf.surat-resmi', compact('surat'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('Surat-'.Str::slug($surat->perihal).'.pdf');
    }

    // Menghapus surat keluar beserta file lampirannya
    public function destroy($id): RedirectResponse
    {
        $surat = SuratKeluar::with('lampiran')->findOrFail($id);

        // Hapus file fisik lampiran di storage jika ada
        foreach ($surat->lampiran as $file) {
            if ($file->lampiran) {
                Storage::disk('public')->delete($file->lampiran);
            }
        }

        // Hapus relasi penerima & lampiran, lalu hapus surat utama
        $surat->kepada()->delete();
        $surat->lampiran()->delete();
        $surat->delete();

        return redirect()
            ->route('riwayat-keluar.index')
            ->with('success', 'Surat keluar berhasil dihapus.');
    }
}
