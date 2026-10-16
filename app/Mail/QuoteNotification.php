<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class QuoteNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public readonly object $quote) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Yeni teklif talebi #'.$this->quote->id);
    }

    public function content(): Content
    {
        return new Content(view: 'mail.quote-notification');
    }
}
