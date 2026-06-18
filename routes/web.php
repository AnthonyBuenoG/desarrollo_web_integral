<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\HijoController;



Route::get('/', [WelcomeController::class, 'inicio']);
Route::get('/heredar', [HijoController::class, 'inicio']); //Funciona