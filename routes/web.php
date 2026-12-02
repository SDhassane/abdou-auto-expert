<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SuperAdminController;

// 👇 LANGUE
Route::get('/lang/{locale}', [\App\Http\Controllers\LanguageController::class, 'switch'])->name('lang.switch');

// ==========================================
// ROUTES PUBLIQUES
// ==========================================

Route::get('/', [PageController::class, 'accueil'])->name('accueil')->middleware('log.visiteur');
Route::post('/reservation', [ReservationController::class, 'store'])->name('reservation.store');
Route::get('/whatsapp-track', function() {
    return response()->json(['success' => true]);
})->name('whatsapp.track');

// ==========================================
// AUTHENTIFICATION (MAGIC LINK) - NOUVEAU
// ==========================================

// 1. Page secrète pour taper son email
Route::get('/acces-prive', [AuthController::class, 'showLogin'])->name('login');
Route::post('/acces-prive', [AuthController::class, 'sendMagicLink'])->name('login.send');

// 2. Lien cliqué depuis l'email
Route::get('/magic-login/{token}', [AuthController::class, 'loginWithMagicLink'])->name('login.magic');

// 3. Déconnexion
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==========================================
// ESPACE ADMIN (Super Admin uniquement)
// ==========================================

Route::middleware(['auth', 'role:super_admin'])->group(function () {
    Route::get('/supadmin', [SuperAdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/supadmin/reservations', [SuperAdminController::class, 'reservations'])->name('admin.reservations');
    Route::get('/supadmin/visiteurs', [SuperAdminController::class, 'visiteurs'])->name('admin.visiteurs');
    Route::get('/supadmin/whatsapp', [SuperAdminController::class, 'whatsapp'])->name('admin.whatsapp');
    Route::post('/admin/create', [SuperAdminController::class, 'store'])->name('admin.store');
    Route::delete('/admin/{user}', [SuperAdminController::class, 'destroy'])->name('admin.destroy');
});