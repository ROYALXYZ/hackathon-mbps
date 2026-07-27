<?php

namespace App\Http\Controllers;

use App\Models\WorkflowForm;
use Illuminate\Http\Request;

class ConversionClaimReviewController extends Controller
{
    public function form(Request $request, WorkflowForm $workflowForm, string $decision)
    {
        $this->guard($request, $workflowForm, $decision);
        return view('conversion-claim-review', compact('workflowForm', 'decision'));
    }

    public function store(Request $request, WorkflowForm $workflowForm, string $decision)
    {
        $this->guard($request, $workflowForm, $decision);
        $rules=['note'=>[in_array($decision,['revision','rejected'],true)?'required':'nullable','string','max:2000']];
        if($decision==='approved')$rules['scores']=['required','array'];
        if($decision==='approved')$rules['scores.*']=['required','numeric','min:0','max:100'];
        $data=$request->validate($rules);
        $formData=$workflowForm->data;
        if($decision==='approved'){
            $expected=collect($formData['items'])->pluck('outcome_id')->map(fn($id)=>(string)$id)->sort()->values();
            abort_unless(collect(array_keys($data['scores']))->map(fn($id)=>(string)$id)->sort()->values()->all()===$expected->all(),422,'Data CPMK tidak sesuai.');
            $formData['items']=collect($formData['items'])->map(function($item)use($data){$item['score']=(float)$data['scores'][$item['outcome_id']];return $item;})->all();
        }
        $formData['review_note']=$data['note']??null;
        $workflowForm->update(['status'=>$decision,'data'=>$formData]);
        return view('conversion-claim-review-result', compact('workflowForm','decision'));
    }

    private function guard(Request $request, WorkflowForm $workflowForm, string $decision): void
    {
        abort_unless(in_array($decision,['approved','revision','rejected'],true),404);
        abort_unless($request->hasValidSignature(),403,'Link review tidak valid atau sudah kedaluwarsa.');
        abort_unless($workflowForm->form_key==='klaim-nilai',404);
        abort_unless($workflowForm->status==='submitted',409,'Pengajuan sudah direview.');
    }
}
