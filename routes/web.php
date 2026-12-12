<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DemarcheController;

// Page d'accueil publique
Route::get('/', [DemarcheController::class, 'landing'])->name('home');

// Récapitulatif public accessible par jeton (sans connexion requise)
Route::get('/recapitulatif/{token}', [DemarcheController::class, 'recapitulatifPublic'])->name('recapitulatif.public');

// Pages légales
Route::view('/politique-confidentialite', 'politique-confidentialite')->name('privacy');
Route::view('/conditions-utilisation', 'conditions-utilisation')->name('terms');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');

    // Mot de passe oublié
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

    // Google OAuth
    Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout.get');

// ──────────────────────────────────────────
// Routes Utilisateur Connecté
// ──────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/verification', [DemarcheController::class, 'verificationStart'])->name('verification');
    Route::post('/verification/save', [DemarcheController::class, 'saveVerification'])->name('verification.save');
    Route::get('/historique', [DemarcheController::class, 'historique'])->name('historique');
    Route::delete('/historique/{verification}', [DemarcheController::class, 'historiqueDelete'])->name('historique.delete');
});

// ──────────────────────────────────────────
// Routes Administrateur
// ──────────────────────────────────────────

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/dashboard');
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // ── Démarches CRUD ──
    Route::get('/demarches',                     [AdminController::class, 'demarches'])->name('demarches');
    Route::post('/demarches',                    [AdminController::class, 'demarchesStore'])->name('demarches.store');
    Route::put('/demarches/{demarche}',          [AdminController::class, 'demarchesUpdate'])->name('demarches.update');
    Route::delete('/demarches/{demarche}',       [AdminController::class, 'demarchesDestroy'])->name('demarches.destroy');
    Route::patch('/demarches/{demarche}/toggle', [AdminController::class, 'demarchesToggle'])->name('demarches.toggle');

    // ── Pièces & contrôles CRUD ──
    Route::get('/pieces',              [AdminController::class, 'pieces'])->name('pieces');
    Route::post('/pieces',             [AdminController::class, 'piecesStore'])->name('pieces.store');
    Route::put('/pieces/{piece}',      [AdminController::class, 'piecesUpdate'])->name('pieces.update');
    Route::delete('/pieces/{piece}',   [AdminController::class, 'piecesDestroy'])->name('pieces.destroy');

    // ── Questions de situation CRUD ──
    Route::get('/questions',               [AdminController::class, 'questions'])->name('questions');
    Route::post('/questions',              [AdminController::class, 'questionsStore'])->name('questions.store');
    Route::put('/questions/{question}',    [AdminController::class, 'questionsUpdate'])->name('questions.update');
    Route::delete('/questions/{question}', [AdminController::class, 'questionsDestroy'])->name('questions.destroy');

    // ── Tester l'assistant (bac à sable) ──
    Route::get('/tester',          [AdminController::class, 'tester'])->name('tester');
    Route::post('/tester/evaluer', [AdminController::class, 'testerEvaluer'])->name('tester.evaluer');
});
