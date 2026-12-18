<?php

use App\Http\Controllers\MedicalAssistantController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MedicalAssistantController::class, 'index'])->name('medical.index');
Route::post('/analyze', [MedicalAssistantController::class, 'analyze'])->name('medical.analyze');
