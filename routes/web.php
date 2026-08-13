<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LugarController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/lugares', [LugarController::class, 'index']);
Route::get('/lugares/{id}', [LugarController::class, 'show']);
Route::get('/contacto', [LugarController::class, 'contacto']);
Route::post('/contacto', [LugarController::class, 'enviarContacto']);
