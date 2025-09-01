<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function (){
    return view('home');
})->name('home');


Route::get('/register', function(){
    return view('login.register');
})->name('register');

use App\Http\Controllers\UserRegisterController;

Route::post('/register', [UserRegisterController::class, 'register'])->name('register');
Route::get('/auth/google', [UserRegisterController::class, 'redirectToGoogle']);
Route::get('/auth/google/callback', [UserRegisterController::class, 'handleGoogleCallback']);


Route::get('/product-submission', function(){
    return view('product_submission');
})->name('product_submission');