<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\FormController;
use App\Http\Controllers\Api\FormFieldController;
use App\Http\Controllers\Api\FormResponseController;

// FORM CRUD
Route::get('/forms', [FormController::class, 'index']);
Route::post('/forms', [FormController::class, 'store']);
Route::get('/forms/{id}', [FormController::class, 'show']);
Route::put('/forms/{id}', [FormController::class, 'update']);
Route::delete('/forms/{id}', [FormController::class, 'destroy']);

// FORM FIELDS
Route::post('/forms/{id}/fields', [FormFieldController::class, 'store']);
Route::get('/forms/{id}/fields', [FormFieldController::class, 'index']);

// FORM RESPONSES
Route::post('/forms/{id}/responses', [FormResponseController::class, 'store']);
Route::get('/forms/{id}/responses', [FormResponseController::class, 'index']);

// Auth (bawaan laravel)
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
