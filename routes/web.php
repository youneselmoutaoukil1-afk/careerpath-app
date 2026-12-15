<?php
use App\Http\Controllers\CvController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\TestController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('accueil');
});

Route::middleware('guest')->group(function () {
    Route::get('/inscription', [AuthController::class, 'showRegister']);
    Route::post('/inscription', [AuthController::class, 'register']);

    Route::get('/connexion', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/connexion', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::get('/cv/nouveau', [CvController::class, 'create']);
    Route::post('/cv', [CvController::class, 'store']);
    Route::get('/cv/{cv}', [CvController::class, 'show']);
    Route::post('/cv/{cv}/analyser', [CvController::class, 'analyser']);

    Route::post('/cv/{cv}/test', [TestController::class, 'store']);
    Route::get('/tests/{test}', [TestController::class, 'show']);
    Route::post('/tests/{test}/repondre', [TestController::class, 'repondre']);
    Route::post('/tests/{test}/training', [TestController::class, 'training']);
    Route::post('/deconnexion', [AuthController::class, 'logout']);
    Route::get('/profil', [ProfilController::class, 'index']);
});

Route::middleware(['auth', 'is_admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard']);
});
