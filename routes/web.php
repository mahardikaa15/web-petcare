<?php

use Illuminate\Support\Facades\Route;

// Landing Page (HTML awal Anda bisa dipindah ke sini)
Route::get('/', function () { return view('welcome'); });

Route::get('/login', function () { return view('login'); });
Route::get('/register', function () { return view('register'); }); // Buat register.blade.php nanti
Route::get('/bookings/edit/{uuid}', function ($uuid) {
    return view('edit_booking', ['uuid' => $uuid]);
});

// Halaman Dashboard (Akses Frontend)
Route::get('/dashboard', function () { return view('dashboard'); });
Route::get('/bookings/create', function () { return view('create_booking'); });
Route::get('/bookings/detail/{uuid}', function ($uuid) {
    return view('detail_booking', ['uuid' => $uuid]);
});
Route::get('/bookings/detail/{uuid}', function ($uuid) {
    return view('detail_booking', ['uuid' => $uuid]);
});
Route::get('/pets', function () { return view('pets'); });
Route::get('/profile', function () {
    return view('profile');
});
