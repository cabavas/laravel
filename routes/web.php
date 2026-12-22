<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TaskController;


Route::get('/home', [HomeController::class, 'index'])-> name('home');
Route::redirect('/', '/home');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
});

Route::get('/login', [AuthController::class, 'showLogin'])-> name('login');
Route::get('/register', [AuthController::class, 'showRegister'])-> name('register');
Route::post('/register', [AuthController::class, 'store'])-> name('register.store');
Route::post('/login', [AuthController::class, 'login'])->name('login.authenticate');
Route::get('/logout', [AuthController::class, 'logout']);