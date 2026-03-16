<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route:: get('/test', function () {
    return response() -> json(['message' => 'API funcinando']);
});

Route:: middleware('auth:sanctum') ->group(function () {
    Route::get('user', function (Request $request){
        return $request->user();
    });
});
