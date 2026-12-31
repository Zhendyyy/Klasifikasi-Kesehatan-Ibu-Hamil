<?php

use App\Http\Controllers\RiskClassificationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [RiskClassificationController::class, 'index'])->name('screening.index');
Route::post('/prediksi', [RiskClassificationController::class, 'predict'])->name('screening.predict');
Route::get('/hasil', [RiskClassificationController::class, 'result'])->name('screening.result');
