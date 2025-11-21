<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Form extends Model
{
use HasFactory;


protected $fillable = ['title','slug','description'];


public function fields()
{
return $this->hasMany(FormField::class)->orderBy('order');
}


public function responses()
{
return $this->hasMany(FormResponse::class);
}
}