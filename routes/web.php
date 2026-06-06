<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'app'     => 'PharmaDispo API',
        'version' => 'v1',
        'status'  => 'running',
    ]);
});

// Route nommée login pour éviter les erreurs de redirection Sanctum
Route::get('/login', function () {
    return response()->json([
        'success' => false,
        'message' => 'Non authentifié. Veuillez vous connecter via /api/v1/auth/login',
    ], 401);
})->name('login');