<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/login','/auth/login')->name('login');
Route::view('/register','/auth/register');
Route::view('/dashboard','/dashboard')->name('dashboard');
Route::view("/create-task",'/pages/create-task')->name('create-task');
Route::post('register',[UserController::class,'register'])->name('register');
Route::post('login',[UserController::class,'login'])->name('login');
