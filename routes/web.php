<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Middleware\EnsureSuperAdmin;
use App\Http\Middleware\EnsureEduAdmin;

Route::get('/', fn () => redirect()->route('admin.login'));

// General login fallback
Route::get('/login', [AuthController::class, 'showAdminLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/lang/{locale}', function (string $locale) {
    if (in_array($locale, ['fa', 'en', 'de'])) {
        session(['locale' => $locale]);
    }
    return back();
})->name('lang.switch');

// Public employee quiz routes
Route::prefix('quiz')->name('quiz.')->group(function () {
    Route::get('/{token}', [QuizController::class, 'showVerify'])->name('verify');
    Route::post('/{token}/verify', [QuizController::class, 'verifyAndStart'])->name('verify.post');
    Route::post('/{token}/start', [QuizController::class, 'startExam'])->name('start');
    Route::post('/{token}/submit', [QuizController::class, 'submitQuiz'])->name('submit');
});

// Education Admin (Login + Isolated Panel)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showAdminLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'AdminLogin'])->name('login.post');

    Route::middleware(['auth', EnsureEduAdmin::class])->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/employees', [AdminController::class, 'employees'])->name('employees.index');
        Route::delete('/employees/{employee}', [AdminController::class, 'destroyEmployee'])->name('employees.destroy');
        Route::post('/employees', [AdminController::class, 'storeEmployee'])->name('employees.store');
        Route::get('/settings', [AdminController::class, 'settings'])->name('settings.index');
        Route::post('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
        Route::post('/questions', [SuperAdminController::class, 'uploadQuestions'])->name('questions.upload');
    });
});

// Super Admin (Login + Isolated Panel)
Route::prefix('super')->name('super.')->group(function () {
    Route::get('/login', [AuthController::class, 'showSuperLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'superLogin'])->name('login.post');

    Route::middleware(['auth', EnsureSuperAdmin::class])->group(function () {
        Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('dashboard');
        Route::post('/settings', [SuperAdminController::class, 'updateSettings'])->name('settings.update');
        Route::post('/admins', [SuperAdminController::class, 'storeAdmin'])->name('admins.store');
        Route::post('/questions', [SuperAdminController::class, 'uploadQuestions'])->name('questions.upload');
    });
});
