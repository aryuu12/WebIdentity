<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('WelcomeToMyProject');
});
Route::get('/Biodata', function () {
    return view('Biodata');
});
Route::get('/RiwayatPendidikan', function () {
    return view('RiwayatPendidikan');
});
Route::get('/Prestasi', function () {
    return view('Prestasi');
});


