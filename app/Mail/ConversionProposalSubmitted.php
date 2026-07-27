<?php

namespace App\Mail;

use App\Models\Internship;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ConversionProposalSubmitted extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Internship $internship)
    {
        $this->internship->loadMissing('conversionProposal.items.course.outcomes');
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Usulan konversi baru perlu direview - RAMA');
    }

    public function content(): Content
    {
        $proposal = $this->internship->conversionProposal;
        return new Content(view: 'emails.conversion-proposal-submitted', with: [
            'reviewUrls' => collect(['approved', 'revision', 'rejected'])->mapWithKeys(fn ($decision) => [$decision => \Illuminate\Support\Facades\URL::temporarySignedRoute('dpl.conversion.review.form', now()->addDays(7), ['conversionProposal' => $proposal, 'decision' => $decision])])->all(),
        ]);
    }
}
