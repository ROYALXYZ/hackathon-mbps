<?php

namespace App\Mail;

use App\Models\Internship;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DplAssigned extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Internship $internship) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'DPL telah ditetapkan - RAMA');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.dpl-assigned');
    }
}
