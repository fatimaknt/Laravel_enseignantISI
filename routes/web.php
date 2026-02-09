<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EnseignantController;

Route::get('/', function () {
    return view('welcome');
});

Route::patch('enseignants/{enseignant}/toggle', [EnseignantController::class, 'toggle'])->name('enseignants.toggle');

Route::resource('enseignants', EnseignantController::class);
