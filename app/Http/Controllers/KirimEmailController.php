<?php

namespace App\Http\Controllers;

use App\Mail\EmailLangsungMail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class KirimEmailController extends Controller
{
    /**
     * Show the form for sending an email directly.
     */
    public function create(): View
    {
        Gate::authorize('kirimEmail');

        return view('kirim-email.create');
    }

    /**
     * Send the email immediately through the configured mailer.
     */
    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('kirimEmail');

        $validated = $request->validate([
            'kepada' => ['required', 'email', 'max:255'],
            'subjek' => ['required', 'string', 'max:255'],
            'pesan' => ['required', 'string', 'max:10000'],
            'lampiran' => ['nullable', 'array', 'max:5'],
            'lampiran.*' => ['file', 'mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png,zip', 'max:5120'],
        ]);

        $user = $request->user();
        $emailPengirim = $user->pegawai->email ?? $user->email;

        try {
            Mail::to($validated['kepada'])->send(new EmailLangsungMail(
                subjek: $validated['subjek'],
                pesan: $validated['pesan'],
                namaPengirim: $user->name,
                emailPengirim: $emailPengirim,
                lampiran: $request->file('lampiran', []),
            ));
        } catch (TransportExceptionInterface $exception) {
            Log::error('Gagal mengirim email langsung.', [
                'user_id' => $user->id,
                'kepada' => $validated['kepada'],
                'error' => $exception->getMessage(),
            ]);

            return back()->withInput()
                ->with('error', 'Email gagal dikirim. Periksa konfigurasi email server atau coba lagi nanti.');
        }

        return redirect()->route('kirim-email.create')
            ->with('success', 'Email berhasil dikirim ke '.$validated['kepada'].'.');
    }
}
