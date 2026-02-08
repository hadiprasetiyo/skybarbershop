<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LogoutController;

// routes/web.php
Route::get('/', function () {
    return view('welcome'); // resources/views/landingpage.blade.php
})->name('welcome');

Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');