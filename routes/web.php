<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Accueil\AccueilController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Client\ClientController;

Route::get('/', [AccueilController::class, 'index_portfolio'])->name('index');

Route::get('/projets', [AccueilController::class, 'index_projets'])->name('index_projets');
Route::get('/equipes', [AccueilController::class, 'index_equipes'])->name('index_equipes');
Route::get('/demande_devis', [AccueilController::class, 'demande_devis'])->name('demande_devis');

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::get('/register', [AuthController::class, 'register'])->name('register');

Route::get('/client', [ClientController::class, 'dashboard'])->name('dashboard.client');
Route::get('/client/projets', [ClientController::class, 'projets'])->name('projet.client');
Route::get('/client/projets/dtails', [ClientController::class, 'details_projet'])->name('details.projet.client');
Route::get('/client/messages', [ClientController::class, 'messages'])->name('messages.client');
Route::get('/client/factures', [ClientController::class, 'factures'])->name('factures.client');