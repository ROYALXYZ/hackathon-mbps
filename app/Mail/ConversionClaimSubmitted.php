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

class ConversionClaimSubmitted extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Internship $internship, public WorkflowForm $claim) {}
    public function envelope(): Envelope { return new Envelope(subject: 'Pengajuan konversi magang perlu direview - RAMA'); }
    public function content(): Content
    {
        $report=WorkflowForm::where(['internship_id'=>$this->internship->id,'form_key'=>'laporan-magang'])->firstOrFail();
        $logbook=WorkflowForm::where(['internship_id'=>$this->internship->id,'form_key'=>'logbook'])->first();
        $evidence=['attendance'=>$report->data['attendance_evidence']??null,'summary'=>$report->data['summary']??null,'conclusion'=>$report->data['conclusion']??null,'logbook'=>$logbook?->data['entries']??[],'photos'=>collect($report->data['photo_paths']??[])->keys()->map(fn($index)=>URL::temporarySignedRoute('public.report-evidence',now()->addDays(7),['workflowForm'=>$report,'type'=>'photo','index'=>$index]))->all(),'certificate'=>!empty($report->data['certificate_path'])?URL::temporarySignedRoute('public.report-evidence',now()->addDays(7),['workflowForm'=>$report,'type'=>'certificate','index'=>0]):null];
        return new Content(view:'emails.conversion-claim-submitted',with:['items'=>$this->claim->data['items'],'evidence'=>$evidence,'reviewUrls'=>collect(['approved','revision','rejected'])->mapWithKeys(fn($decision)=>[$decision=>URL::temporarySignedRoute('dpl.claim.review.form',now()->addDays(7),['workflowForm'=>$this->claim,'decision'=>$decision])])->all()]);
    }
}
