<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CardController;

Route::get('/', function () {
    return view('welcome');
});




Route::get('/cards', [CardController::class, 'index']);
Route::post('/save', [CardController::class, 'save']);
Route::get('/export', [CardController::class, 'export']);