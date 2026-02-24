<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;

// Accueil (fil)
Route::get('/', [PostController::class, 'feed'])->name('home');

// Auth
Route::get('/connexion', [AuthController::class, 'login'])->name('login');
Route::post('/connexion', [AuthController::class, 'authenticate']);

Route::get('/inscription', [AuthController::class, 'register'])->name('register');
Route::post('/inscription', [AuthController::class, 'store']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Profil
Route::get('/profil/{user}', [ProfileController::class, 'show'])->name('profile');

// Posts
Route::post('/post', [PostController::class, 'store'])->middleware('auth');
