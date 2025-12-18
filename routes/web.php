<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthTestController;

Route::get('/callback', [AuthTestController::class, 'callback']);

Route::get('/', function () {
    return view('welcome');
});
