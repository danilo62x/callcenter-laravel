<?php

use App\Http\Controllers\AppCcController;
use App\Http\Controllers\AppController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// ─── Public marketing site (navbar + footer) ─────────────────
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/recursos', [SiteController::class, 'features'])->name('features');
Route::get('/precos', [SiteController::class, 'pricing'])->name('pricing');
Route::get('/sobre', [SiteController::class, 'about'])->name('about');
Route::get('/contato', [SiteController::class, 'contact'])->name('contact');

// ─── Auth (guest only, blank layout) ─────────────────────────
Route::middleware('guest.mock')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── App (operação/supervisor — auth-gated, sidebar + topbar) ─
Route::middleware('auth.mock')->group(function () {
    Route::get('/app', [AppController::class, 'dashboard'])->name('dashboard');
    Route::get('/app/atendimento', [AppCcController::class, 'softphone'])->name('app.softphone');
    Route::get('/app/chamadas', [AppCcController::class, 'calls'])->name('app.calls');
    Route::get('/app/filas', [AppCcController::class, 'queues'])->name('app.queues');
    Route::get('/app/agentes', [AppCcController::class, 'agents'])->name('app.agents');
    Route::get('/app/campanhas', [AppCcController::class, 'campaigns'])->name('app.campaigns');
    Route::get('/app/configuracoes', [AppController::class, 'settings'])->name('app.settings');
});

// ─── Fallback 404 ────────────────────────────────────────────
Route::fallback(fn () => response()->view('pages.not-found', ['pageTitle' => '404'], 404));
