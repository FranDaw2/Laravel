<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EjemploController;
use App\Http\Controllers\comprarcontroller; // Corrige el uso del namespace y nombre de clase

Route::get('/controla', [EjemploController::class, 'index']);

Route::get('/', function () {
    return view('welcome');
});

Route::get('/saludo', function () {
    return "hola tronco";
});

// Corrige la ruta para que el parámetro esté entre llaves y la sintaxis de la función anónima
Route::get('/comprar/{articulo}', [comprarcontroller::class, 'index']);


