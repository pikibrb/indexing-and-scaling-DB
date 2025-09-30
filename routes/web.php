<?php

use App\Http\Controllers\BenchmarkController;
use Illuminate\Support\Facades\Route;


Route::get('/', [BenchmarkController::class, 'index'])->name('benchmark');
Route::post('/run-benchmark', [BenchmarkController::class, 'run'])->name('run.benchmark');
