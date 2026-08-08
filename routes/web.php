<?php

use App\Http\Controllers\ApiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('formulario');
});

Route::match(['GET', 'POST', 'PUT', 'DELETE'], '/api', [ApiController::class, 'index']);