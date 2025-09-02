<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PartnerMail extends Mailable
{
    use Queueable, SerializesModels;

    public $partner; // pour passer les données à la vue

    public function __construct($partner)
    {
        $this->partner = $partner;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Bienvenue partenaire !',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contact-confirmation', // ta vue email dédiée
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
