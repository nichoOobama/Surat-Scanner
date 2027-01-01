<?php

use App\Http\Controllers\WebcamController;
use Illuminate\Support\Facades\Route;

Route::get('index', [WebcamController::class, 'index'])->name('index');
Route::get('webcam', [WebcamController::class, 'webcam'])->name('webcam.index');
Route::post('webcam/capture', [WebcamController::class, 'store'])->name('webcam.capture');
Route::post('webcam/extract', [WebcamController::class, 'extract'])->name('webcam.extract');