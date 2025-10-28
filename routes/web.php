<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route parameter dengan 2 nilai
Route::get('/tiket/{tempat}/{harga}', function ($tempat, $harga) {
    return view('tiket', [
        'tempat' => $tempat,
        'harga' => $harga
    ]);
});

Route::get('/profil/{nama}', function ($nama) {
    return view('profil', ['nama' => $nama]);
});

