<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class PengingatMail extends Mailable
{
    public function __construct(
        public string $judul,
        public string $isi,
        public string $namaFolder,
        public string $batas,
        public string $namaLembaga,
        public string $pengirim,
        public string $url,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: '[SIMORMA] '.$this->judul);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.pengingat');
    }
}