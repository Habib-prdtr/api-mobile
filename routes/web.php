<?php

use Illuminate\Support\Facades\Route;

// Web interface is disabled. Only API routes are enabled.
Route::any('{any}', function () {
    return response()->json([
        'message' => 'Not Found',
    ], 404);
})->where('any', '.*');

