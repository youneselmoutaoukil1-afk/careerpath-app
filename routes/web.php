<?php
use App\Http\Controllers\CvController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\TestController;
use Illuminate\Support\Facades\Route;

// Page d'accueil
Route::get('/', function () {
    return view('accueil');
});

// Routes pour les visiteurs (non connectés)
Route::middleware('guest')->group(function () {
    Route::get('/inscription', [AuthController::class, 'showRegister']);
    Route::post('/inscription', [AuthController::class, 'register']);

    Route::get('/connexion', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/connexion', [AuthController::class, 'login']);
});

// Routes pour les utilisateurs connectés
Route::middleware('auth')->group(function () {
    Route::get('/cv/nouveau', [CvController::class, 'create']);
    Route::post('/cv', [CvController::class, 'store']);
    Route::get('/cv/{cv}', [CvController::class, 'show']);
    Route::post('/cv/{cv}/analyser', [CvController::class, 'analyser']);

    // Nhar 7 : le QCM
    Route::post('/cv/{cv}/test', [TestController::class, 'store']);
    Route::get('/tests/{test}', [TestController::class, 'show']);
    Route::post('/tests/{test}/repondre', [TestController::class, 'repondre']); // une question à la fois
    Route::post('/tests/{test}/training', [TestController::class, 'training']); // Nhar 8
    Route::post('/deconnexion', [AuthController::class, 'logout']);
    Route::get('/profil', [ProfilController::class, 'index']);
});



// Routes réservées aux administrateurs (comme le TP3)
Route::middleware(['auth', 'is_admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard']);
});
