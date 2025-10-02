<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EkskulController;

Route::get('/beranda', function () {
    return view('index');
});
Route::get('/profil', function () {
    return view('profil');
});

Route::get('/galeri', function () {
    return view('galeri');
});
Route::get('/ekstrakulikuler', [EkskulController::class, 'index']);