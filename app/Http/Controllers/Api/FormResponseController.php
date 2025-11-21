<?php

namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Form;
use App\Models\FormResponse;
use App\Models\FormResponseValue;


class FormResponseController extends Controller
{
public function submit(Request $r, $slug){
$form = Form::with('fields')->where('slug',$slug)->firstOrFail();


// minimal: simpan response
$resp = FormResponse::create(['form_id'=>$form->id]);


foreach($form->fields as $field){
$val = $r->input('field_'.$field->id);
// jika checkbox => array
if(is_array($val)) $val = json_encode($val);
FormResponseValue::create([
'response_id'=>$resp->id,
'field_id'=>$field->id,
'value'=>$val,
]);
}


return response()->json(['ok'=>true],201);
}


public function indexResponses($formId){
$form = Form::with(['responses.values.field'])->findOrFail($formId);
return $form->responses;
}
}
