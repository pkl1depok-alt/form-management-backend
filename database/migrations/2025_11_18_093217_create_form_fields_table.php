<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


class CreateFormFieldsTable extends Migration
{
public function up()
{
Schema::create('form_fields', function (Blueprint $table) {
$table->id();
$table->foreignId('form_id')->constrained('forms')->onDelete('cascade');
$table->string('label');
$table->string('type'); // text, textarea, radio, checkbox
$table->text('options')->nullable(); // JSON string if needed
$table->boolean('required')->default(false);
$table->integer('order')->default(0);
$table->timestamps();
});
}


public function down()
{
Schema::dropIfExists('form_fields');
}
}