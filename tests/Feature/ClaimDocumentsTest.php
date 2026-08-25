<?php

namespace Tests\Feature;

use App\Models\Internship;
use App\Models\WorkflowForm;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClaimDocumentsTest extends TestCase
{
    use RefreshDatabase;

    public function test_claim_documents_are_reused_without_student_input(): void
    {
        $internship=Internship::create(['id_magang'=>'FIK1','nim'=>'31.1','student_name'=>'MHS','student_email'=>'mhs@test.test','study_program'=>'IF','company_name'=>'PT','fik_status'=>'approved','fik_document_path'=>'fik/1/pengantar.pdf']);
        WorkflowForm::create(['internship_id'=>$internship->id,'form_key'=>'laporan-magang','status'=>'draft','data'=>['summary'=>'Laporan']]);
        $this->withSession(['student_internship_id'=>$internship->id])->get('/mahasiswa/form/dokumen-klaim')->assertOk()->assertInertia(fn($page)=>$page->component('Mahasiswa/Klaim/Dokumen')->has('documents',4)->where('documents.0.label','Laporan Magang')->where('documents.1.label','KRS')->where('documents.2.label','Surat Pengantar')->where('documents.3.label','Surat Balasan Mitra'));
        $this->withSession(['student_internship_id'=>$internship->id])->post('/mahasiswa/form/dokumen-klaim',['data'=>['Laporan'=>'PALSU']])->assertRedirect('/mahasiswa/form/dokumen-klaim');
        $form=WorkflowForm::where(['internship_id'=>$internship->id,'form_key'=>'dokumen-klaim'])->firstOrFail();
        $this->assertSame('submitted',$form->status);
        $this->assertCount(4,$form->data['documents']);
    }
}
