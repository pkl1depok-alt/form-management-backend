<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;


class FormResponse extends Model
{
protected $fillable = ['form_id'];


public function values(){ return $this->hasMany(FormResponseValue::class,'response_id'); }
public function form(){ return $this->belongsTo(Form::class); }
}
