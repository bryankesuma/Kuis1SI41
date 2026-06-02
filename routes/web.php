<?php

use App\Http\Controllers\FakultasController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('/fakultas', FakultasController::class);

Route::get('/fakultas', function () {
    return view('fakultas.list-fakultas');
});

Route::get('/fakultas', function () {
    return view('fakultas.edit-fakultas');
});

Route::get('/fakultas', function () {
    return view('fakultas.detail-fakultas');
});