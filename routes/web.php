<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('layouts.app');
});

Route::get('/login', function () {
    return view('auth.login');
});

Route::get('/dasboard', function () {
    return view('layouts.app');
});
