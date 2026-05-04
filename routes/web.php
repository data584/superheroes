<?php

use App\Http\Controllers\SuperheroeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('superheroes.index');
});

//  nombre del parámetro a "superheroe" (en español)
Route::resource('superheroes', SuperheroeController::class)
    ->parameters(['superheroes' => 'superheroe']);
