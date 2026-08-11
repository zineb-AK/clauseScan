<?php

use App\Http\Controllers\AnalysisController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContractController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('contracts', ContractController::class)
        ->only(['index', 'store', 'destroy'])
        ->names('api.contracts');
    Route::post('contracts/{contract}/analyze', [ContractController::class, 'analyze'])->name('api.contracts.analyze');
    Route::get('analyses', [AnalysisController::class, 'index'])->name('api.analyses.index');
    Route::get('analyses/{analysis}', [AnalysisController::class, 'show'])->name('api.analyses.show');
    Route::get('analyses/{analysis}/report', [AnalysisController::class, 'report'])->name('api.analyses.report');
});
