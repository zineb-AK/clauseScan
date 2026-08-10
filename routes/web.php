<?php

use App\Http\Controllers\AnalysisController;
use App\Http\Controllers\Web\AnalysisController as WebAnalysisController;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\ContractController as WebContractController;
use App\Http\Controllers\Web\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return view('welcome');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/contracts', [WebContractController::class, 'index'])->name('contracts.index');
    Route::get('/contracts/create', [WebContractController::class, 'create'])->name('contracts.create');
    Route::post('/contracts', [WebContractController::class, 'store'])->name('contracts.store');
    Route::get('/contracts/{contract}', [WebContractController::class, 'show'])->name('contracts.show');
    Route::post('/contracts/{contract}/analyze', [WebContractController::class, 'analyze'])->name('contracts.analyze');
    Route::delete('/contracts/{contract}', [WebContractController::class, 'destroy'])->name('contracts.destroy');

    Route::get('/analyses/{analysis}', [WebAnalysisController::class, 'show'])->name('analyses.show');
    Route::get('/analyses/{analysis}/report', [AnalysisController::class, 'report'])->name('analyses.report');
});
