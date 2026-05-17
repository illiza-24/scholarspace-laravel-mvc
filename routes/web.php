<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BeasiswaController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/beasiswa', [BeasiswaController::class, 'index']);

Route::get('/beasiswa/create', [BeasiswaController::class, 'create']);
Route::post('/beasiswa', [BeasiswaController::class, 'store']);
Route::get('/beasiswa/{id}/edit', [BeasiswaController::class, 'edit']);
Route::post('/beasiswa/{id}/update', [BeasiswaController::class, 'update']);
Route::get('/beasiswa/{id}/delete', [BeasiswaController::class, 'destroy']);