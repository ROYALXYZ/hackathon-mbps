<?php

namespace App\Mail;

use App\Models\Internship;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class StudentActivationEmail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Internship $internship,
        public string $token,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Aktivasi Akun RAMA - ' . $this->internship->nim);
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.student-activation',
            with: [
                'name' => $this->internship->student_name,
                'nim' => $this->internship->nim,
                'activationUrl' => route('student.activation.form', [
                    'internship' => $this->internship->id,
                    'token' => $this->token,
                ]),
            ],
        );
    }
}
