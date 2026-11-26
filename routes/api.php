<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// hello wold api
Route::get('/hello', function () {
    return response()->json([
        'message' => 'Hello, API!'
    ]);
});



