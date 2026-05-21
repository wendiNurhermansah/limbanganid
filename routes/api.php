<?php

use Illuminate\Support\Facades\Route;

Route::get('/api/csrf-token', function () {
    return response()->json(['csrf_token' => csrf_token()]);
});
