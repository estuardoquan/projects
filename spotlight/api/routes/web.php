<?php

use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('login', 'login');

Route::name('login')
    ->middleware('guest')
    ->post('/login', [
        AuthController::class,
        'login',
    ]);
