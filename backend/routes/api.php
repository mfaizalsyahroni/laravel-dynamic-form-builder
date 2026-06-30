<?php

use App\Http\Controllers\FormController;
use Illuminate\Support\Facades\Route;

Route::get('/forms/{id}',        [FormController::class, 'show']);
Route::post('/forms/{id}/submit', [FormController::class, 'submit']);