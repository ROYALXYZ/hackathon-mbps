<?php

namespace App\Mail;

use App\Models\Internship;
use App\Models\WorkflowForm;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;

class PartnerAssessmentRequested extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Internship $internship, public WorkflowForm $assessment) {}
    public function envelope(): Envelope { return new Envelope(subject: 'Permintaan penilaian magang - RAMA'); }
    public function content(): Content { return new Content(view: 'emails.partner-assessment-requested', with: ['assessmentUrl' => URL::temporarySignedRoute('partner.assessment.form', now()->addDays(7), ['workflowForm' => $this->assessment])]); }
}
