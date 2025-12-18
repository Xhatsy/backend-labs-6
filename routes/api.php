<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthTestController;

Route::get('/', [AuthTestController::class, 'index'])->name('auth.index');
Route::get('/callback', [AuthTestController::class, 'callback'])->name('auth.callback');
Route::post('/get-token', [AuthTestController::class, 'getToken'])->name('auth.getToken');

Route::middleware('auth:keycloak')->group(function () {
    Route::get('/view-products', function () {
        return response()->json(['message' => 'Viewing products']);
    })->middleware('keycloak.role:ProductsApiViewer');

    Route::post('/edit-products', function () {
        return response()->json(['message' => 'Editing products']);
    })->middleware('keycloak.role:ProductsApiWriter');
});

