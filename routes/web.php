<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', function() {
    return view('auth.login');
})->name('login');

Route::get('/dashboard', function(){
    return view('dashboard');
})->name('dashboard');

Route::get('/bookings/create', function(){
    return view('bookings.create');
})->name('bookings.create');

Route::get('/my-bookings', function () {
    return view('bookings.index');
})->name('bookings.index');
