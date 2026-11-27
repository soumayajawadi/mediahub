<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\ContenuController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// 1. Routes de base
Route::get('/', [PageController::class, 'accueil'])->name('accueil');
Route::get('/a-propos', [PageController::class, 'aPropos'])->name('a-propos');
Route::get('/connexion', [AuthController::class, 'creerConnexion'])->name('login');

// 2. Categories
Route::resource('categories', CategorieController::class);

// 3. Contenus
// A. Routes protégées
Route::middleware('auth')->group(function () {
    Route::resource('contenus', ContenuController::class)
        ->parameters(['contenus' => 'publication']) // <-- ICI
        ->only(['create', 'store', 'edit', 'update', 'destroy']);
});

// B. Routes publiques
Route::resource('contenus', ContenuController::class)
    ->parameters(['contenus' => 'publication']) // <-- ET ICI
    ->except(['create', 'store', 'edit', 'update', 'destroy']);

// 4. Admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/tableau-de-bord', [AdminController::class, 'index'])->name('dashboard');
});

// 5. Auth
Route::middleware('guest')->group(function () {
    Route::get('/inscription', [AuthController::class, 'create'])->name('inscription');
    Route::post('/inscription', [AuthController::class, 'store']);
    Route::get('/connexion', [AuthController::class, 'creerConnexion'])->name('connexion');
    Route::post('/connexion', [AuthController::class, 'connecter']);
});

Route::middleware('auth')->group(function () {
    Route::post('/deconnexion', [AuthController::class, 'deconnecter'])->name('deconnexion');
});