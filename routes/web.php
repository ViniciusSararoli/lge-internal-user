<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', 'App\\Http\\Controllers\\ProductivityController@index')->name('dashboard');
