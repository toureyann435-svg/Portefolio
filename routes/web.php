<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Accueil\AccueilController;
use App\Http\Controllers\Auth\AuthController;

Route::get('/', [AccueilController::class, 'index_portfolio'])->name('index');

Route::get('/projets', [AccueilController::class, 'index_projets'])->name('index_projets');
Route::get('/equipes', [AccueilController::class, 'index_equipes'])->name('index_equipes');

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::get('/register', [AuthController::class, 'register'])->name('register');