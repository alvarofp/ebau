<?php

use App\Http\Controllers\ExamenController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/examenes/matematicas', [ExamenController::class, 'matematicas'])
    ->name('examenes.matematicas');
