<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdController;
use App\Http\Controllers\AuthController;

Route::redirect('/', '/ads');

Route::controller(AdController::class)->group(function () {
    Route::get('/ads', 'index')->name('ads.index');
    Route::get('/ads/create', 'create')->name('ads.create')->middleware('auth');
    Route::post('/ads', 'store')->name('ads.store');
    Route::get('/ads/{ad}', 'show')->whereNumber('ad')->name('ads.show');
    Route::get('/ads/{ad}/edit', 'edit')->name('ads.edit');
    Route::put('/ads/{ad}', 'update')->name('ads.update');
    Route::delete('/ads/{ad}', 'destroy')->name('ads.destroy');
});

Route::controller(AuthController::class)->group(function () {
    Route::get('/login', 'showLoginForm')->name('login');
    Route::post('/login', 'authenticate')->name('login.authenticate');
    Route::post('/logout', 'logout')->name('logout');

    Route::get('/register', 'showRegistrationForm')->name('register');
    Route::post('/register', 'register')->name('register.store');
});