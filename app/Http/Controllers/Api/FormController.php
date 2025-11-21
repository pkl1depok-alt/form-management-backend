<?php

namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Form;
use App\Models\FormField;
use Illuminate\Support\Str;


class FormController extends Controller
{
public function index(){ return Form::with('fields')->get(); }


public function store(Request $r){
$r->validate(['title'=>'required']);
$slug = Str::slug($r->title).'-'.Str::random(5);
$form = Form::create(['title'=>$r->title,'description'=>$r->description,'slug'=>$slug]);
return response()->json($form,201);
}


public function show($idOrSlug){
$form = Form::with('fields')->where('slug',$idOrSlug)->orWhere('id',$idOrSlug)->firstOrFail();
return $form;
}


public function addField(Request $r, $formId){
$r->validate(['label'=>'required','type'=>'required']);
$options = $r->options ? json_encode($r->options) : null;
$field = FormField::create([
'form_id'=>$formId,
'label'=>$r->label,
'type'=>$r->type,
'options'=>$options,
'required'=>$r->required ? 1 : 0,
'order'=>$r->order ?? 0,
]);
return response()->json($field,201);
}


public function destroy($id){
$form = Form::findOrFail($id);
$form->delete();
return response()->json(['ok'=>true]);
}
}
