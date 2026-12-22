<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class EmailLangsungMail extends Mailable
{
    use Queueable;

    /**
     * @param array<int, string> $lampiran
     */
    public function __construct(
        public string $subjek,
        public string $pesan,
        public string $namaPengirim,
        public string $emailPengirim,
        public string $urlSurat,
        public array $lampiran = [],
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [
                new Address($this->emailPengirim, $this->namaPengirim)
            ],
            subject: $this->subjek,
        );
    }

   public function content(): Content
    {
        return new Content(
            view: 'mail.email-langsung',
            with: [
                'subjek' => $this->subjek,
                'urlSurat' => $this->urlSurat,
                'pesan' => $this->pesan,
                'namaPengirim' => $this->namaPengirim,
                'emailPengirim' => $this->emailPengirim,
            ],
        );
    }

    /**
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return array_map(
            fn (string $path): Attachment =>
                Attachment::fromStorageDisk('public', $path),
            $this->lampiran,
        );
    }
}
