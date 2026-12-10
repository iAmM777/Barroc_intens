<?php

namespace App\Mail;

use App\Models\Quote;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class QuoteMail extends Mailable
{
    use SerializesModels;

    public function __construct(public Quote $quote) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Uw offerte #'.$this->quote->id.' van Barroc Intens',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.quote',
            with: ['customer' => $this->quote->customer, 'snapshot' => $this->quote->pricing_snapshot],
        );
    }
}
