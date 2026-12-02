<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ApplyController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProviderController;

Route::get('/',         [IndexController::class,    'index']);
Route::get('/login',    [LoginController::class,    'index']);
Route::post('/login',   [LoginController::class,    'doLogin']);
Route::get('/apply',    [ApplyController::class,    'index']);
Route::get('/admin',    [AdminController::class,    'index']);
Route::get('/customer', [CustomerController::class, 'index']);
Route::get('/provider', [ProviderController::class, 'index']);
