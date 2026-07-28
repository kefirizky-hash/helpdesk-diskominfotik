<?php

use App\Http\Controllers\jsController;
use Illuminate\Support\Facades\Route;

Route::prefix('js')->as('js')->group(function () {
    Route::any('/{layout}/{page}/{file}', [jsController::class, 'javaScript']);
});

Route::middleware('guest')->group(function () {
    Route::get('/', fn () => view('frontend.welcome'))->name('welcome');
});

Route::post('sign-in', 'Backend\Auth\AuthController@login')
    ->middleware('throttle:10,1')
    ->name('sign-in');

Route::post('sign-up', 'Backend\Auth\AuthController@register')
    ->middleware('throttle:5,1')
    ->name('sign-up');
