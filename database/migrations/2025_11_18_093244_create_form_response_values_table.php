<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


class CreateFormResponseValuesTable extends Migration
{
public function up()
{
Schema::create('form_response_values', function (Blueprint $table) {
$table->id();
$table->foreignId('response_id')->constrained('form_responses')->onDelete('cascade');
$table->foreignId('field_id')->constrained('form_fields')->onDelete('cascade');
$table->text('value')->nullable();
$table->timestamps();
});
}


public function down()
{
Schema::dropIfExists('form_response_values');
}
}