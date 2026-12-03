<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'landing');
Route::view('/login', 'login');
Route::view('/dashboard', 'dashboard');
Route::view('/form', 'form');
