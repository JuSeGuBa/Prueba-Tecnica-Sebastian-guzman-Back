<?php

use Illuminate\Support\Facades\Route;

// Solo rutas web, no API
Route::get('/', function () {
    return view('welcome');
});
