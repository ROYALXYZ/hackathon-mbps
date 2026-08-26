<?php

namespace App\Http\Controllers;

use App\Models\Internship;
use App\Models\WorkflowForm;
use Illuminate\Http\Request;

class ClaimDocumentsController extends Controller
{
    public function edit(Request $request)
    {
        $internship=$this->internship($request);
        $form=WorkflowForm::where(['internship_id'=>$internship->id,'form_key'=>'dokumen-klaim'])->first();
        return inertia('Mahasiswa/Klaim/Dokumen',['internship'=>$internship,'form'=>$form,'documents'=>$this->documents($internship)]);
    }

    public function store(Request $request)
    {
        $internship=$this->internship($request);
        $form=WorkflowForm::where(['internship_id'=>$internship->id,'form_key'=>'dokumen-klaim'])->first();
        abort_if($form?->status==='submitted',409,'Dokumen sudah dikonfirmasi.');
        $documents=$this->documents($internship);
        abort_if(collect($documents)->contains(fn($document)=>!$document['available']),422,'Dokumen klaim belum lengkap.');
        WorkflowForm::updateOrCreate(['internship_id'=>$internship->id,'form_key'=>'dokumen-klaim'],['data'=>['documents'=>$documents],'status'=>'submitted']);
        return redirect()->route('student.claim-documents.edit')->with('success','Dokumen terkonfirmasi. Lanjutkan klaim nilai.');
    }

    private function internship(Request $request): Internship { return Internship::findOrFail($request->session()->get('student_internship_id')); }
    private function documents(Internship $internship): array
    {
        $report=WorkflowForm::where(['internship_id'=>$internship->id,'form_key'=>'laporan-magang'])->exists();
        return [
            ['label'=>'Laporan Magang','source'=>'RAMA','available'=>$report],
            ['label'=>'KRS','source'=>'Data FIK','available'=>true],
            ['label'=>'Surat Pengantar','source'=>'FIK','available'=>(bool)$internship->fik_document_path],
            ['label'=>'Surat Balasan Mitra','source'=>'FIK','available'=>(bool)$internship->fik_document_path],
        ];
    }
}
